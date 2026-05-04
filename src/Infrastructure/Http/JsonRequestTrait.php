<?php

declare(strict_types=1);

namespace App\Infrastructure\Http;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Validator\ValidatorInterface;

trait JsonRequestTrait
{
    /**
     * Decodifica el body JSON de la request.
     *
     * @return array<string, mixed>
     */
    private function decodeJson(Request $request): array
    {
        $data = json_decode($request->getContent(), true);

        if (JSON_ERROR_NONE !== json_last_error() || !is_array($data)) {
            return [];
        }

        return $data;
    }

    /**
     * Valida un DTO y retorna JsonResponse 422 si hay errores, null si es válido.
     */
    private function validate(object $dto, ValidatorInterface $validator): ?JsonResponse
    {
        $violations = $validator->validate($dto);
        if (0 === count($violations)) {
            return null;
        }

        $details = [];
        foreach ($violations as $violation) {
            $details[] = [
                'field' => $violation->getPropertyPath(),
                'message' => $violation->getMessage(),
            ];
        }

        return new JsonResponse(
            ['code' => 'VALIDATION_ERROR', 'message' => 'Error de validación.', 'details' => $details],
            Response::HTTP_UNPROCESSABLE_ENTITY
        );
    }

    private function notFound(string $message): JsonResponse
    {
        return new JsonResponse(['code' => 'NOT_FOUND', 'message' => $message], Response::HTTP_NOT_FOUND);
    }
}
