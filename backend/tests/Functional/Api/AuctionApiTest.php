<?php

namespace App\Tests\Functional\Api;

use App\Entity\User;
use App\Entity\VehicleType;
use App\Tests\Functional\DatabaseSchemaTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AuctionApiTest extends WebTestCase
{
    use DatabaseSchemaTrait;

    private EntityManagerInterface $em;
    private KernelBrowser $client;

    protected static function getKernelClass(): string
    {
        return \App\Kernel::class;
    }

    protected function setUp(): void
    {
        parent::setUp();

        self::ensureKernelShutdown();

        $this->client = static::createClient();

        $this->em = static::getContainer()->get(EntityManagerInterface::class);

        # Recreate schema + seed minimal data for each test
        $this->recreateSchema($this->em);
        $this->seedBaseData();
    }

    protected function tearDown(): void
    {
        if (isset($this->em) && $this->em->isOpen()) {
            $this->em->clear();
        }

        parent::tearDown();
        self::ensureKernelShutdown();
    }

    private function seedBaseData(): void
    {
        # Vehicle Types
        $ordinary = (new VehicleType())
            ->setCode('ordinary')
            ->setLabel('Ordinaire')
            ->setIsActive(true)
            ->setBuyerFeePercent(10)
            ->setBuyerFeeMin(10)
            ->setBuyerFeeMax(50)
            ->setSellerSpecialPercent(2);

        $luxury = (new VehicleType())
            ->setCode('luxury')
            ->setLabel('De luxe')
            ->setIsActive(true)
            ->setBuyerFeePercent(10)
            ->setBuyerFeeMin(25)
            ->setBuyerFeeMax(200)
            ->setSellerSpecialPercent(4);

        $this->em->persist($ordinary);
        $this->em->persist($luxury);

        // --- User ---
        $user = (new User())->setEmail('demo@example.com');

        /** @var UserPasswordHasherInterface $hasher */
        $hasher = static::getContainer()->get(UserPasswordHasherInterface::class);
        $user->setPassword($hasher->hashPassword($user, 'demo123'));

        $this->em->persist($user);
        $this->em->flush();
    }

    private function loginAndGetToken(): string
    {
        // Using the same client instance
        $this->client->request(
            'POST',
            '/api/auth/login',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode([
                'email' => 'demo@example.com',
                'password' => 'demo123',
            ], JSON_THROW_ON_ERROR)
        );

        self::assertResponseIsSuccessful();

        $data = json_decode(
            $this->client->getResponse()->getContent() ?: '[]',
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        self::assertIsArray($data);
        self::assertArrayHasKey('token', $data, 'Login response must contain "token".');

        return (string) $data['token'];
    }

    public function test_unauthorized_requests_are_rejected(): void
    {
        $this->client->request('GET', '/api/quotes');

        self::assertSame(401, $this->client->getResponse()->getStatusCode());
    }

    public function test_get_vehicle_types(): void
    {
        $token = $this->loginAndGetToken();

        $this->client->request('GET', '/api/vehicle-types', server: [
            'HTTP_AUTHORIZATION' => 'Bearer ' . $token,
        ]);

        self::assertResponseIsSuccessful();

        $data = json_decode(
            $this->client->getResponse()->getContent() ?: '[]',
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        self::assertIsArray($data);

        $codes = array_map(static fn ($row) => $row['code'] ?? null, $data);
        self::assertContains('ordinary', $codes);
        self::assertContains('luxury', $codes);
    }

    public function test_create_list_and_show_quote(): void
    {
        $token = $this->loginAndGetToken();

        // 1) Create quote
        $this->client->request('POST', '/api/quotes', server: [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_AUTHORIZATION' => 'Bearer ' . $token,
        ], content: json_encode([
            'basePrice' => 1000,
            'vehicleType' => 'ordinary',
        ], JSON_THROW_ON_ERROR));
        
        self::assertTrue(in_array($this->client->getResponse()->getStatusCode(), [200, 201, 422], true));

        $created = json_decode(
            $this->client->getResponse()->getContent() ?: '[]',
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        self::assertIsArray($created);
        self::assertArrayHasKey('id', $created);
        self::assertSame(1000.0, (float) $created['basePrice']);
        self::assertSame('ordinary', $created['vehicleType']['code']);

        // checking is Fee columns exist
        self::assertArrayHasKey('fees', $created);
        self::assertArrayHasKey('base', $created['fees']);
        self::assertArrayHasKey('special', $created['fees']);
        self::assertArrayHasKey('association', $created['fees']);
        self::assertArrayHasKey('storage', $created['fees']);

        $id = (int) $created['id'];

        // 2) List quotes
        $this->client->request('GET', '/api/quotes', server: [
            'HTTP_AUTHORIZATION' => 'Bearer ' . $token,
        ]);

        self::assertResponseIsSuccessful();

        $list = json_decode(
            $this->client->getResponse()->getContent() ?: '[]',
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        self::assertIsArray($list);
        self::assertNotEmpty($list);

        // 3) Show quote details
        $this->client->request('GET', '/api/quotes/' . $id, server: [
            'HTTP_AUTHORIZATION' => 'Bearer ' . $token,
        ]);

        self::assertResponseIsSuccessful();

        $detail = json_decode(
            $this->client->getResponse()->getContent() ?: '[]',
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        self::assertIsArray($detail);
        self::assertSame($id, (int) $detail['id']);
        self::assertArrayHasKey('feeLines', $detail);
        self::assertIsArray($detail['feeLines']);
        self::assertNotEmpty($detail['feeLines']);

        $first = $detail['feeLines'][0];
        self::assertArrayHasKey('code', $first);
        self::assertArrayHasKey('label', $first);
        self::assertArrayHasKey('amount', $first);
    }

    public function test_create_quote_with_invalid_vehicle_type_returns_error(): void
    {
        $token = $this->loginAndGetToken();

        $this->client->request('POST', '/api/quotes', server: [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_AUTHORIZATION' => 'Bearer ' . $token,
        ], content: json_encode([
            'basePrice' => 1000,
            'vehicleType' => 'invalid',
        ], JSON_THROW_ON_ERROR));

        self::assertTrue(in_array($this->client->getResponse()->getStatusCode(), [422, 400, 404], true));
    }
}
