<?php

namespace App\Tests\Functional;

use App\Block\Type\EventsBlock;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Twig\Environment;

/**
 * Rendu du bloc Agenda : filtrage des dates passées, masquage automatique
 * de la section vide, et mise en forme du menu de la soirée.
 */
class EventsBlockRenderTest extends KernelTestCase
{
    private Environment $twig;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->twig = static::getContainer()->get(Environment::class);
    }

    /** @param array<int, array<string, string>> $items */
    private function render(array $items, array $extra = []): string
    {
        $data = array_merge((new EventsBlock())->getDefaultData(), $extra, ['items' => $items]);

        return $this->twig->render('blocks/events.html.twig', ['data' => $data]);
    }

    private function dans(int $jours): string
    {
        return (new \DateTimeImmutable(sprintf('%+d days', $jours)))->format('Y-m-d');
    }

    public function testPastEventsAreDropped(): void
    {
        $html = $this->render([
            ['date' => $this->dans(-3), 'title' => 'Belote de la semaine dernière'],
            ['date' => $this->dans(7), 'title' => 'Grand loto de Noël'],
        ]);

        $this->assertStringNotContainsString('Belote de la semaine dernière', $html);
        $this->assertStringContainsString('Grand loto de Noël', $html);
    }

    public function testTodayIsStillShown(): void
    {
        $html = $this->render([['date' => $this->dans(0), 'title' => 'Belote de ce soir']]);

        $this->assertStringContainsString('Belote de ce soir', $html);
    }

    public function testSectionDisappearsWhenNothingIsLeft(): void
    {
        $html = $this->render([['date' => $this->dans(-1), 'title' => 'Soirée passée']]);

        $this->assertSame('', trim($html), 'La section ne doit rien rendre du tout quand il ne reste aucune date.');
    }

    public function testSectionDisappearsWithoutAnyEvent(): void
    {
        $this->assertSame('', trim($this->render([])));
    }

    public function testEventWithoutDateIsAlwaysShown(): void
    {
        $html = $this->render([['date' => '', 'title' => 'Privatisation sur demande']]);

        $this->assertStringContainsString('Privatisation sur demande', $html);
    }

    public function testEventWithoutTitleIsIgnored(): void
    {
        $this->assertSame('', trim($this->render([['date' => $this->dans(5), 'title' => '']])));
    }

    public function testMenuIsRenderedWithCoursesAndPrice(): void
    {
        $html = $this->render([[
            'date' => $this->dans(10),
            'title' => 'Saint-Sylvestre',
            'badge' => 'Réservation obligatoire',
            'by' => 'by Poupy',
            'menu_title' => 'Menu du Nouvel An',
            'menu_price' => '70 €',
            'menu_courses' => "Coupe de soupe de champagne\nEntrée | Saint-Jacques à la plancha ; Fondue de poireaux",
            'menu_note' => 'Vins à partir de 20 € la bouteille.',
        ]]);

        $this->assertStringContainsString('Menu du Nouvel An', $html);
        $this->assertStringContainsString('70 €', $html);
        $this->assertStringContainsString('Coupe de soupe de champagne', $html);
        $this->assertStringContainsString('Saint-Jacques à la plancha', $html);
        $this->assertStringContainsString('Fondue de poireaux', $html);
        $this->assertStringContainsString('Vins à partir de 20 € la bouteille.', $html);
        $this->assertStringContainsString('Réservation obligatoire', $html);
        $this->assertStringContainsString('by Poupy', $html);
    }

    public function testNoMenuMarkupWhenNoMenuTitle(): void
    {
        $html = $this->render([[
            'date' => $this->dans(2),
            'title' => 'Blind test de Noël',
            'menu_courses' => 'Entrée | Quelque chose',
        ]]);

        $this->assertStringNotContainsString('Quelque chose', $html, 'Sans titre de menu, l\'encart ne doit pas s\'afficher.');
    }

    public function testPhoneIsRenderedAsACallableLink(): void
    {
        $html = $this->render(
            [['date' => $this->dans(4), 'title' => 'Belote']],
            ['phone' => '06 72 78 51 69', 'phone_href' => '+33672785169'],
        );

        $this->assertStringContainsString('href="tel:+33672785169"', $html);
        $this->assertStringContainsString('06 72 78 51 69', $html);
    }

    public function testAnchorIsRendered(): void
    {
        $html = $this->render([['date' => $this->dans(4), 'title' => 'Belote']], ['anchor' => 'agenda']);

        $this->assertStringContainsString('id="agenda"', $html);
    }
}
