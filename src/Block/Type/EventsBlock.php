<?php

namespace App\Block\Type;

use App\Block\AbstractBlockType;
use App\Form\EventItemType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class EventsBlock extends AbstractBlockType
{
    public function getKey(): string
    {
        return 'events';
    }

    public function getLabel(): string
    {
        return 'Agenda / événements';
    }

    public function getDescription(): string
    {
        return 'Liste de dates à venir, chacune pouvant porter son menu. Les dates passées disparaissent toutes seules ; quand il ne reste rien, la section affiche le message de repli, ou se masque si ce message est vide.';
    }

    public function buildForm(FormBuilderInterface $builder): void
    {
        $builder
            ->add('anchor', TextType::class, [
                'label' => 'Ancre HTML',
                'required' => false,
                'help' => 'Ex: agenda → lien #agenda dans la navigation',
            ])
            ->add('title', TextareaType::class, [
                'label' => 'Titre',
                'required' => false,
                'attr' => ['rows' => 2],
                'help' => 'Un retour à la ligne coupe le titre en deux lignes.',
            ])
            ->add('phone_label', TextType::class, [
                'label' => 'Libellé au-dessus du téléphone',
                'required' => false,
                'help' => 'Ex: Réservations',
            ])
            ->add('phone', TextType::class, [
                'label' => 'Téléphone affiché',
                'required' => false,
                'help' => 'Ex: 06 72 78 51 69',
            ])
            ->add('phone_href', TextType::class, [
                'label' => 'Téléphone cliquable',
                'required' => false,
                'help' => 'Ex: +33672785169',
            ])
            ->add('intro', TextareaType::class, [
                'label' => 'Introduction',
                'required' => false,
                'attr' => ['rows' => 2],
            ])
            ->add('items', CollectionType::class, [
                'label' => 'Événements',
                'entry_type' => EventItemType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'prototype' => true,
                'required' => false,
            ])
            ->add('empty_text', TextareaType::class, [
                'label' => 'Message quand il n\'y a plus de date',
                'required' => false,
                'attr' => ['rows' => 2],
                'help' => 'Affiché à la place de la liste une fois toutes les dates passées. Laissez vide pour que la section disparaisse complètement.',
            ])
            ->add('empty_link_label', TextType::class, [
                'label' => 'Libellé du lien de repli',
                'required' => false,
                'help' => 'Ex: Suivre Chez Marcel sur Instagram',
            ])
            ->add('empty_link_url', TextType::class, [
                'label' => 'Adresse du lien de repli',
                'required' => false,
                'help' => 'Ex: https://www.instagram.com/chezmarcelpalavas/ — le lien n\'apparaît que si le libellé et l\'adresse sont tous les deux remplis.',
            ])
            ->add('foot_note', TextareaType::class, [
                'label' => 'Note en bas de section',
                'required' => false,
                'attr' => ['rows' => 2],
                'help' => 'HTML simple autorisé (liens <a>). Affichée dans les deux cas, avec ou sans date à venir.',
            ]);
    }

    public function getDefaultData(): array
    {
        return [
            'anchor' => 'agenda',
            'title' => "Les fêtes\nChez Marcel",
            'phone_label' => 'Réservations',
            'phone' => '',
            'phone_href' => '',
            'intro' => '',
            'items' => [
                [
                    'date' => '',
                    'title' => 'Nouvelle date',
                    'meta' => '',
                    'by' => '',
                    'badge' => '',
                    'text' => '',
                    'menu_title' => '',
                    'menu_subtitle' => '',
                    'menu_price' => '',
                    'menu_courses' => '',
                    'menu_note' => '',
                ],
            ],
            'empty_text' => '',
            'empty_link_label' => '',
            'empty_link_url' => '',
            'foot_note' => '',
        ];
    }
}
