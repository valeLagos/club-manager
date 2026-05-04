<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller;

use App\Application\DTO\AssignToClubRequest;
use App\Application\DTO\CreatePersonRequest;
use App\Application\Service\AssignCoachToClubService;
use App\Application\Service\CreateCoachService;
use App\Application\Service\RemoveCoachFromClubService;
use App\Domain\Entity\Coach;
use App\Infrastructure\Http\JsonRequestTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/coaches')]
class CoachController extends AbstractController
{
    use JsonRequestTrait;

    public function __construct(
        private readonly CreateCoachService $createCoachService,
        private readonly AssignCoachToClubService $assignCoachToClubService,
        private readonly RemoveCoachFromClubService $removeCoachFromClubService,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = $this->decodeJson($request);
        $dto = new CreatePersonRequest(name: (string) ($data['name'] ?? ''));

        if ($error = $this->validate($dto, $this->validator)) {
            return $error;
        }

        $coach = $this->createCoachService->execute($dto->name);

        return new JsonResponse($this->serialize($coach), Response::HTTP_CREATED);
    }

    #[Route('/{id}/assign', methods: ['POST'])]
    public function assign(string $id, Request $request): JsonResponse
    {
        $data = $this->decodeJson($request);
        $dto = new AssignToClubRequest(
            clubId: (string) ($data['club_id'] ?? ''),
            salary: (float) ($data['salary'] ?? 0.0),
        );

        if ($error = $this->validate($dto, $this->validator)) {
            return $error;
        }

        $coach = $this->assignCoachToClubService->execute($id, $dto->clubId, $dto->salary);

        return new JsonResponse($this->serialize($coach));
    }

    #[Route('/{id}/club', methods: ['DELETE'])]
    public function removeFromClub(string $id): JsonResponse
    {
        $coach = $this->removeCoachFromClubService->execute($id);

        return new JsonResponse($this->serialize($coach));
    }

    /** @return array<string, mixed> */
    private function serialize(Coach $coach): array
    {
        return [
            'id' => $coach->getId(),
            'name' => $coach->getName(),
            'salary' => $coach->getSalary(),
            'club_id' => $coach->getClub()?->getId(),
            'club_name' => $coach->getClub()?->getName(),
            'created_at' => $coach->getCreatedAt()->format(\DateTimeInterface::ATOM),
            'updated_at' => $coach->getUpdatedAt()->format(\DateTimeInterface::ATOM),
        ];
    }
}
