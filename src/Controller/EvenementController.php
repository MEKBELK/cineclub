<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Form\EvenementType;
use App\Repository\EvenementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EvenementController extends AbstractController
{
    #[Route('/soirees', name: 'evenement_index')]
    public function index(EvenementRepository $repo): Response
    {
        return $this->render('evenement/index.html.twig', [
            'evenements' => $repo->findBy([], ['dateEvenement' => 'ASC']),
        ]);
    }

    #[Route('/soirees/nouvelle', name: 'evenement_new')]   // avant /soirees/{id} !
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $evenement = new Evenement();
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($evenement);
            $em->flush();
            $this->addFlash('success', 'Soirée ajoutée');
            return $this->redirectToRoute('evenement_show', ['id' => $evenement->getId()]);
        }
        return $this->render('evenement/new.html.twig', ['form' => $form]);
    }


    #[Route('/soirees/{id}/modifier', name: 'evenement_edit', requirements: ['id' => '\d+'])]
    public function edit(Evenement $evenement, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Soirée modifiée');
            return $this->redirectToRoute('evenement_show', ['id' => $evenement->getId()]);
        }
        return $this->render('evenement/edit.html.twig', ['form' => $form, 'evenement' => $evenement]);
    }

    #[Route('/soirees/{id}/supprimer', name: 'evenement_delete', requirements: ['id' => '\d+'])]
    public function delete(Evenement $evenement, EntityManagerInterface $em): Response
    {
        $em->remove($evenement);
        $em->flush();
        $this->addFlash('success', 'Soirée supprimée');
        return $this->redirectToRoute('evenement_index');
    }
    #[Route('/soirees/{id}', name: 'evenement_show', requirements: ['id' => '\d+'])]
    public function show(Evenement $evenement): Response
    {
        return $this->render('evenement/show.html.twig', ['evenement' => $evenement]);
    }
}
