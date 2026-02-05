<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Product;
use App\Repository\ProductRepository;
use OpenApi\Attributes as OA;
#[Route('/api/product', name : 'app_product_')]
#[OA\Tag(name: 'Product', description: 'API endpoints for managing products')]
final class ProductController extends AbstractController
{
    private ProductRepository $repo;

    public function __construct(ProductRepository $repo)
    {
        $this->repo = $repo;
    }
    #[Route('/', name: 'app_product_getall', methods: ['GET'])]
    public function getall(): JsonResponse
    {
        return $this->json($this->repo->getAll());
    }

    #[Route('/{id}', name: 'app_product_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        return $this->json($this->repo->findById($id));
    }

    #[Route('/', name: 'app_product_create', methods: ['POST'])]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Example Product'),
                new OA\Property(property: 'price', type: 'integer', example: 100),
                new OA\Property(property: 'stock', type: 'integer', example: 50),
            ]
        )
    )]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $product = (new Product())
            ->setName($data['name'])
            ->setPrice($data['price'])
            ->setStock($data['stock']);

        $this->repo->save($product);

        return $this->json([
            'message' => 'Product created successfully',
            'product' => [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'price' => $product->getPrice(),
                'stock' => $product->getStock()
            ]
        ]);
    }

    #[Route('/{id}', name: 'app_product_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $existing_product = $this->repo->findById($id);
        if (!$existing_product) {
            return $this->json(['message' => "Product with id $id not found."], 404);
        }

        $data = json_decode($request->getContent(), true);

        $existing_product->setName($data['name']);
        $existing_product->setPrice($data['price']);
        $existing_product->setStock($data['stock']);

        $this->repo->update($existing_product);

        return $this->json($existing_product);
    }

    #[Route('/{id}', name: 'app_product_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $existing_product = $this->repo->findById($id);
        if (!$existing_product) {
            return $this->json(['message' => "Product with id $id not found."
            ], 404);
        }
        $IsSuccessful = $this->repo->delete($existing_product);

        if (!$IsSuccessful) {
            return $this->json(['message' => "Failed to delete product with id $id."
            ], 500);
        }
        
        return $this->json([
            'message' => "Product with id $id has been deleted."
        ]);
    }
}
