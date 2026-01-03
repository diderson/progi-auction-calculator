<?php

namespace App\Infrastructure\Http;

use App\Application\Auction\CreateQuoteHandler;
use App\Infrastructure\Http\View\QuoteViewFactory;
use App\Entity\Quote;
use App\Entity\User;
use App\Entity\VehicleType;
use Doctrine\ORM\EntityManagerInterface;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Auction')]
final class AuctionController extends AbstractController
{
    #[Route('/api/vehicle-types', methods: ['GET'])]
    #[OA\Get(
        path: '/api/vehicle-types',
        summary: 'Liste des types de véhicules actifs',
        description: 'Retourne les types de véhicules utilisables pour créer un devis.',
        tags: ['Auction']
    )]
    #[OA\Response(
        response: 200,
        description: 'Liste des types',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(
                type: 'object',
                properties: [
                    new OA\Property(property: 'code', type: 'string', example: 'ordinary'),
                    new OA\Property(property: 'label', type: 'string', example: 'Ordinaire'),
                ]
            )
        )
    )]
    public function vehicleTypes(EntityManagerInterface $em): JsonResponse
    {
        $types = $em
            ->getRepository(VehicleType::class)
            ->findBy(['isActive' => true], ['id' => 'ASC']);

        return $this->json(array_map(
            static fn (VehicleType $t) => [
                'code' => $t->getCode(),
                'label' => $t->getLabel(),
            ],
            $types
        ));
    }

    #[Route('/api/quotes', methods: ['POST'])]
    #[OA\Post(
        path: '/api/quotes',
        summary: 'Créer un devis',
        description: 'Crée un devis à partir du prix de base et du type de véhicule.',
        tags: ['Auction']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['basePrice', 'vehicleType'],
            properties: [
                new OA\Property(property: 'basePrice', type: 'number', example: 12000),
                new OA\Property(property: 'vehicleType', type: 'string', example: 'ordinary'),
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'Devis créé',
        content: new OA\JsonContent(type: 'object')
    )]
    #[OA\Response(response: 401, description: 'Non authentifié')]
    #[OA\Response(response: 422, description: 'Données invalides')]
    public function create(
        Request $request,
        CreateQuoteHandler $handler,
        QuoteViewFactory $viewFactory
    ): JsonResponse {
        /** @var User|null $user */
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $payload = json_decode($request->getContent() ?: '[]', true);
        if (!is_array($payload)) {
            return $this->json(['error' => 'Invalid JSON'], 400);
        }

        if (!isset($payload['basePrice']) || !is_numeric($payload['basePrice'])) {
            return $this->json(['error' => 'basePrice must be numeric'], 422);
        }

        $basePrice = (float) $payload['basePrice'];
        if ($basePrice < 0) {
            return $this->json(['error' => 'basePrice must be >= 0'], 422);
        }

        $vehicleType = (string) ($payload['vehicleType'] ?? '');
        if ($vehicleType === '') {
            return $this->json(['error' => 'vehicleType is required'], 422);
        }

        try {
            $quote = $handler->handle(
                user: $user,
                basePrice: $basePrice,
                vehicleTypeCode: $vehicleType
            );
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }

        return $this->json($viewFactory->toTableRow($quote), 201);
    }

    #[Route('/api/quotes', methods: ['GET'])]
    #[OA\Get(
        path: '/api/quotes',
        summary: 'Lister les devis',
        description: 'Retourne les devis de l’utilisateur connecté.',
        tags: ['Auction']
    )]
    #[OA\Response(
    response: 200,
    description: 'Liste des devis',
    content: new OA\JsonContent(
        type: 'array',
        items: new OA\Items(
            type: 'object',
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 12),
                new OA\Property(property: 'basePrice', type: 'number', example: 1100),
                new OA\Property(
                    property: 'vehicleType',
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'string', example: 'ordinary'),
                        new OA\Property(property: 'label', type: 'string', example: 'Ordinaire'),
                    ]
                ),
                new OA\Property(
                    property: 'fees',
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'base', type: 'number', example: 100),
                        new OA\Property(property: 'special', type: 'number', example: 20),
                        new OA\Property(property: 'association', type: 'number', example: 5),
                        new OA\Property(property: 'storage', type: 'number', example: 10),
                    ]
                ),
                new OA\Property(property: 'total', type: 'number', example: 1235),
                new OA\Property(property: 'createdAt', type: 'string', format: 'date-time'),
            ]
        )
    )
)]

    #[OA\Response(response: 401, description: 'Non authentifié')]
    public function list(EntityManagerInterface $em, QuoteViewFactory $view): JsonResponse
    {
        /** @var User|null $user */
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $quotes = $em->getRepository(Quote::class)->findBy(
            ['quotedBy' => $user],
            ['createdAt' => 'DESC']
        );

        return $this->json(array_map(
            static fn (Quote $q) => $view->toTableRow($q),
            $quotes
        ));
    }

    #[Route('/api/quotes/{id}', methods: ['GET'])]
    #[OA\Get(
        path: '/api/quotes/{id}',
        summary: 'Détail d’un devis',
        tags: ['Auction']
    )]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Détail du devis')]
    #[OA\Response(response: 401, description: 'Non authentifié')]
    #[OA\Response(response: 403, description: 'Accès interdit')]
    #[OA\Response(response: 404, description: 'Non trouvé')]
    public function show(
        int $id,
        EntityManagerInterface $em,
        QuoteViewFactory $view
    ): JsonResponse {
        /** @var User|null $user */
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $quote = $em->getRepository(Quote::class)->find($id);
        if (!$quote) {
            return $this->json(['error' => 'Not found'], 404);
        }

        if ($quote->getQuotedBy()->getId() !== $user->getId()) {
            return $this->json(['error' => 'Forbidden'], 403);
        }

        return $this->json($view->toDetail($quote));
    }
}
