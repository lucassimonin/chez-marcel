<?php

namespace App\Tests\Unit\Block;

use App\Block\Type\EventsBlock;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormBuilderInterface;

class EventsBlockTest extends TestCase
{
    public function testKeyAndTemplate(): void
    {
        $block = new EventsBlock();

        $this->assertSame('events', $block->getKey());
        $this->assertSame('blocks/events.html.twig', $block->getTemplate());
        $this->assertNotSame('', $block->getLabel());
        $this->assertNotSame('', $block->getDescription());
    }

    public function testDefaultDataCarriesEveryFieldOfTheForm(): void
    {
        $data = (new EventsBlock())->getDefaultData();

        foreach (['anchor', 'title', 'phone_label', 'phone', 'phone_href', 'intro', 'items', 'foot_note'] as $champ) {
            $this->assertArrayHasKey($champ, $data, sprintf('Le champ « %s » manque aux valeurs par défaut.', $champ));
        }

        $this->assertIsArray($data['items']);
        $this->assertNotEmpty($data['items'], 'Un événement d\'exemple doit être présent pour amorcer la saisie.');
    }

    public function testDefaultEventCarriesEveryFieldOfTheEntryForm(): void
    {
        $evenement = (new EventsBlock())->getDefaultData()['items'][0];

        $attendus = ['date', 'title', 'meta', 'by', 'badge', 'text', 'menu_title', 'menu_subtitle', 'menu_price', 'menu_courses', 'menu_note'];
        foreach ($attendus as $champ) {
            $this->assertArrayHasKey($champ, $evenement, sprintf('Le champ « %s » manque à l\'événement par défaut.', $champ));
        }
    }

    public function testBuildFormDeclaresTheExpectedFields(): void
    {
        $ajoutes = [];
        $builder = $this->createMock(FormBuilderInterface::class);
        $builder->method('add')->willReturnCallback(function (string $name) use (&$ajoutes, $builder) {
            $ajoutes[] = $name;

            return $builder;
        });

        (new EventsBlock())->buildForm($builder);

        $this->assertSame(array_keys((new EventsBlock())->getDefaultData()), $ajoutes);
    }
}
