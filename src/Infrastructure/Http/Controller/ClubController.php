<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller;

use App\Application\DTO\ChangeClubBudgetRequest;
use App\Application\DTO\CreateClubRequest;
use App\Application\Service\ChangeClubBudgetService;
use App\Application\Service\CreateClubService;
use App\Domain\Entity\Club;
use App\Domain\Repository\ClubRepositoryInterface;
use App\Domain\Repository\PlayerRepositoryInterface;
use App\Infrastructure\Http\JsonRequestTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/clubs')]
class ClubController extends AbstractController
{
    use JsonRequestTrait;

    public function __construct(
        private readonly CreateClubService $createClubService,
        private readonly ChangeClubBudgetService $changeClubBudgetService,
        private readonly ClubRepositoryInterface $clubRepository,
        private readonly PlayerRepositoryInterface $playerRepository,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = $this->decodeJson($request);
        $dto = new CreateClubRequest(
            name: (string) ($data['name'] ?? ''),
            budget: (float) ($data['budget'] ?? 0.0),
        );

        if ($error = $this->validate($dto, $this->validator)) {
            return $error;
        }

        $club = $this->createClubService->execute($dto->name, $dto->budget);

        return new JsonResponse($this->serializeClub($club), Response::HTTP_CREATED);
    }

    #[Route('/{id}/budget', methods: ['PATCH'])]
    public function changeBudget(string $id, Request $request): JsonResponse
    {
        $data = $this->decodeJson($request);
        $dto = new ChangeClubBudgetRequest(budget: (float) ($data['budget'] ?? 0.0));

        if ($error = $this->validate($dto, $this->validator)) {
            return $error;
        }

        $club = $this->changeClubBudgetService->execute($id, $dto->budget);

        return new JsonResponse($this->serializeClub($club));
    }

    #[Route('/{id}/players', methods: ['GET'])]
    public function listPlayers(string $id, Request $request): JsonResponse
    {
        $club = $this->clubRepository->findById($id);
        if (null === $club) {
            return $this->notFound("Club '{$id}' no encontrado.");
        }

        $name = $request->query->get('name');
        $page = max(1, (int) $request->query->get('page', 1));
        $pageSize = max(1, min(100, (int) $request->query->get('pageSize', 20)));

        $result = $this->playerRepository->findByClubPaginated($id, $name ?: null, $page, $pageSize);

        $items = array_map(fn ($p) => [
            'id' => $p->getId(),
            'name' => $p->getName(),
            'salary' => $p->getSalary(),
            'created_at' => $p->getCreatedAt()->format(\DateTimeInterface::ATOM),
        ], $result['items']);

        return new JsonResponse([
            'data' => $items,
            'meta' => [
                'total' => $result['total'],
                'page' => $page,
                'page_size' => $pageSize,
                'total_pages' => (int) ceil($result['total'] / $pageSize),
            ],
        ]);
    }

    /** @return array<string, mixed> */
    private function serializeClub(Club $club): array
    {
        return [
            'id' => $club->getId(),
            'name' => $club->getName(),
            'budget' => $club->getBudget(),
            'total_salaries' => $club->getTotalSalaries(),
            'created_at' => $club->getCreatedAt()->format(\DateTimeInterface::ATOM),
            'updated_at' => $club->getUpdatedAt()->format(\DateTimeInterface::ATOM),
        ];
    }
}
