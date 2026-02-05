<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    private ProductRepository $repo;

    public function __construct(ProductRepository $repo)
    {
        $this->repo = $repo;
    }

    #[Route('/', name: 'app_main_homepage', methods: ['GET'])]
    public function homepage(): Response
    {
        return $this->render("Product/product.html.twig", [
            'products' => $this->repo->getAll()
        ]);
    }


}
