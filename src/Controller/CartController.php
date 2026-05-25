<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    public function __construct(private CartHandler $gestionPanier)
    {
    }

    #[Route('/cart', name: 'app_cart')]
    public function index(): Response
    {
        $monPanier = $this->gestionPanier->getCart();

        return $this->render('cart/index.html.twig', [
            'cart' => $monPanier,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(int $id, Request $req, ProductRepository $repoProduit): Response
    {
        $prod = $repoProduit->find($id);
        if (!$prod) {
            throw $this->createNotFoundException('Produit introuvable');
        }

        // qte choisie par l'user
        $qte = (int) $req->request->get('quantity', 1);

        $nouvelItem = new \App\Cart\CartItem();
        $nouvelItem->setProduct($prod);
        $nouvelItem->setQuantity($qte);

        $panierActuel = $this->gestionPanier->getCart();
        $this->gestionPanier->add($nouvelItem, $panierActuel);

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id, ProductRepository $repoProduit): Response
    {
        $prod = $repoProduit->find($id);

        if ($prod) {
            $panierActuel = $this->gestionPanier->getCart();
            $itemASupprimer = new \App\Cart\CartItem();
            $itemASupprimer->setProduct($prod);
            $this->gestionPanier->remove($itemASupprimer, $panierActuel);
        }

        return $this->redirectToRoute('app_cart');
    }
}
