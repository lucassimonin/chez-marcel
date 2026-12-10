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
        return 'Liste de dates à venir, chacune pouvant porter son menu. Les dates passées disparaissent toutes seules et la section se masque quand il ne reste rien.';
    }

    public function buildForm(FormBuilderInterface $builder): void
    {
        $builder
            ->add('anchor', TextType::class, [
                'label' => 'Ancre HTML',
                'required' => false,
                'help' => 'Ex: agenda → lien #agenda dans la navigation',
            ])
            ->add('title', TextType::class, [
                'label' => 'Titre',
                'required' => false,
                'help' => 'Un retour à la ligne est autorisé : « Les fêtes\\nChez Marcel »',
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
            ->add('foot_note', TextareaType::class, [
                'label' => 'Note en bas de section',
                'required' => false,
                'attr' => ['rows' => 2],
                'help' => 'HTML simple autorisé (liens <a>)',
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
            'foot_note' => '',
        ];
    }
}
