<?php

namespace App\Controller;

use App\Repository\CritiqueRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class MesCritiquesController extends AbstractController
{
    #[Route('/mes-critiques', name: 'mes_critiques')]
    #[IsGranted('ROLE_USER')]                                   // réservée aux membres
    public function index(CritiqueRepository $repo): Response
    {
        return $this->render('critique/mes_critiques.html.twig', [
            'critiques' => $repo->findBy(
                ['membre' => $this->getUser()],                 // seulement les critiques de l'utilisateur connecté
                ['creeLe' => 'DESC']                            // les plus récentes d'abord
            ),
        ]);
    }
}