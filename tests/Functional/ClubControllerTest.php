<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ClubControllerTest extends WebTestCase
{
    public function testCreateClubReturns201(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/clubs',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['name' => 'Test Club', 'budget' => 1_000_000.0])
        );

        $this->assertResponseStatusCodeSame(201);
        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertSame('Test Club', $data['name']);
        $this->assertEqualsWithDelta(1_000_000.0, $data['budget'], 0.001);
        $this->assertArrayHasKey('id', $data);
    }

    public function testCreateClubValidationFailsWithMissingName(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/clubs',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['budget' => 1_000_000.0])
        );

        $this->assertResponseStatusCodeSame(422);
        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertSame('VALIDATION_ERROR', $data['code']);
    }

    public function testCreateClubValidationFailsWithNegativeBudget(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/clubs',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['name' => 'Test Club', 'budget' => -100.0])
        );

        $this->assertResponseStatusCodeSame(422);
        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertSame('VALIDATION_ERROR', $data['code']);
    }
}
