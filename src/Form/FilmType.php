<?php

namespace App\Form;

use App\Entity\Film;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
             ->add('titre', TextType::class, [
                'label' => 'Titre du film',
                'attr' => ['placeholder' => 'Ex. : La Haine'],
            ])
            ->add('annee', IntegerType::class, [
                'label' => 'Année de sortie',
                'attr' => ['min' => 1895],
            ])
            ->add('realisateur', TextType::class, [
                'label' => 'Réalisé par',
            ])
            ->add('genre', ChoiceType::class, [
                'label' => 'Genre',
                'choices' => [
                    'Animation' => 'animation',
                    'Drame' => 'drame',
                    'Science-fiction' => 'science-fiction',
                    'Thriller' => 'thriller',
                    'Western' => 'western',
                ],
                'placeholder' => 'Choisir un genre',
            ])
            ->add('note', IntegerType::class, [
                'label' => 'Note du club (sur 10)',
                'attr' => ['min' => 0, 'max' => 10],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Film::class,
        ]);
    }
}
