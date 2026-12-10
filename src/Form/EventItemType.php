<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Un événement de l'agenda : une date, un intitulé, et — facultativement —
 * le menu servi ce soir-là.
 *
 * La date est stockée en chaîne « AAAA-MM-JJ » pour rester sérialisable en
 * JSON dans Block::data, et c'est elle qui fait disparaître l'événement du
 * site le lendemain.
 */
class EventItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'label' => 'Date',
                'required' => false,
                'widget' => 'single_text',
                'input' => 'string',
                'input_format' => 'Y-m-d',
                'help' => 'L\'événement disparaît du site le lendemain de cette date.',
            ])
            ->add('title', TextType::class, [
                'label' => 'Intitulé',
                'required' => false,
                'help' => 'Ex: Grand loto de Noël',
            ])
            ->add('meta', TextType::class, [
                'label' => 'Horaire / précision',
                'required' => false,
                'help' => 'Ex: Début à 20 h 30 — s\'affiche en petites capitales sous le titre',
            ])
            ->add('by', TextType::class, [
                'label' => 'Animé par',
                'required' => false,
                'help' => 'Ex: by Poupy — s\'affiche en italique doré à côté de l\'horaire',
            ])
            ->add('badge', TextType::class, [
                'label' => 'Pastille',
                'required' => false,
                'help' => 'Ex: Réservation obligatoire — laissez vide pour ne rien afficher',
            ])
            ->add('text', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['rows' => 2],
            ])
            ->add('menu_title', TextType::class, [
                'label' => 'Titre du menu',
                'required' => false,
                'help' => 'Remplissez ce champ pour afficher l\'encart menu. Ex: Menu du Nouvel An',
            ])
            ->add('menu_subtitle', TextType::class, [
                'label' => 'Sous-titre du menu',
                'required' => false,
                'help' => 'Ex: Préparé par le chef Maxence et son équipe',
            ])
            ->add('menu_price', TextType::class, [
                'label' => 'Prix du menu',
                'required' => false,
                'help' => 'Ex: 70 €',
            ])
            ->add('menu_courses', TextareaType::class, [
                'label' => 'Services du menu (un par ligne : Service | Plats séparés par ;)',
                'required' => false,
                'attr' => ['rows' => 7],
                'help' => 'Ex: Entrée | Saint-Jacques à la plancha ; Fondue de poireaux — une ligne sans « | » s\'affiche seule, comme « Assiette de fromages ».',
            ])
            ->add('menu_note', TextType::class, [
                'label' => 'Note sous le menu',
                'required' => false,
                'help' => 'Ex: Vins à partir de 20 € la bouteille, champagne à partir de 50 €.',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => null]);
    }
}
