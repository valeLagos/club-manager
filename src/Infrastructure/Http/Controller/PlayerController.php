<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller;

use App\Application\DTO\AssignToClubRequest;
use App\Application\DTO\CreatePersonRequest;
use App\Application\Service\AssignPlayerToClubService;
use App\Application\Service\CreatePlayerService;
use App\Application\Service\RemovePlayerFromClubService;
use App\Domain\Entity\Player;
use App\Infrastructure\Http\JsonRequestTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/players')]
class PlayerController extends AbstractController
{
    use JsonRequestTrait;

    public function __construct(
        private readonly CreatePlayerService $createPlayerService,
        private readonly AssignPlayerToClubService $assignPlayerToClubService,
        private readonly RemovePlayerFromClubService $removePlayerFromClubService,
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

        $player = $this->createPlayerService->execute($dto->name);

        return new JsonResponse($this->serialize($player), Response::HTTP_CREATED);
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

        $player = $this->assignPlayerToClubService->execute($id, $dto->clubId, $dto->salary);

        return new JsonResponse($this->serialize($player));
    }

    #[Route('/{id}/club', methods: ['DELETE'])]
    public function removeFromClub(string $id): JsonResponse
    {
        $player = $this->removePlayerFromClubService->execute($id);

        return new JsonResponse($this->serialize($player));
    }

    /** @return array<string, mixed> */
    private function serialize(Player $player): array
    {
        return [
            'id' => $player->getId(),
            'name' => $player->getName(),
            'salary' => $player->getSalary(),
            'club_id' => $player->getClub()?->getId(),
            'club_name' => $player->getClub()?->getName(),
            'created_at' => $player->getCreatedAt()->format(\DateTimeInterface::ATOM),
            'updated_at' => $player->getUpdatedAt()->format(\DateTimeInterface::ATOM),
        ];
    }
}
