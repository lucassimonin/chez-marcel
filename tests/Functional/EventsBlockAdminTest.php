<?php

namespace App\Tests\Functional;

use App\Entity\Page;

/**
 * Le bloc Agenda doit être entièrement pilotable depuis l'administration :
 * formulaire présent dans le builder, collection d'événements ajoutable,
 * champs du menu accessibles.
 */
class EventsBlockAdminTest extends DatabaseWebTestCase
{
    private function logIn(): void
    {
        $crawler = $this->client->request('GET', '/admin/login');
        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => 'admin@agence.fr',
            '_password' => 'admin',
        ]);
        $this->client->submit($form);
        $this->client->followRedirect();
    }

    private function openHomepageBuilder(): \Symfony\Component\DomCrawler\Crawler
    {
        $this->logIn();

        $accueil = $this->em->getRepository(Page::class)->findOneBy(['isHomepage' => true, 'locale' => 'fr']);
        $this->assertNotNull($accueil, 'La page d\'accueil française doit exister dans les fixtures.');

        $crawler = $this->client->request('GET', '/admin/pages/'.$accueil->getId());
        $this->assertResponseIsSuccessful();

        return $crawler;
    }

    public function testAgendaBlockAppearsInTheBuilder(): void
    {
        $crawler = $this->openHomepageBuilder();

        $this->assertStringContainsString('Agenda', $crawler->filter('#blocks-list')->text());
    }

    public function testEveryEventFieldIsEditable(): void
    {
        $crawler = $this->openHomepageBuilder();
        $html = $crawler->filter('#blocks-list')->html();

        foreach (['date', 'title', 'meta', 'by', 'badge', 'text', 'menu_title', 'menu_price', 'menu_courses', 'menu_note'] as $champ) {
            $this->assertMatchesRegularExpression(
                '/name="block_\d+\[items\]\[\d+\]\['.$champ.'\]"/',
                $html,
                sprintf('Le champ « %s » d\'un événement doit être éditable dans le builder.', $champ),
            );
        }
    }

    public function testFallbackFieldsAreEditable(): void
    {
        $crawler = $this->openHomepageBuilder();
        $html = $crawler->filter('#blocks-list')->html();

        foreach (['empty_text', 'empty_link_label', 'empty_link_url'] as $champ) {
            $this->assertMatchesRegularExpression(
                '/name="block_\d+\['.$champ.'\]"/',
                $html,
                sprintf('Le champ « %s » doit être éditable dans le builder.', $champ),
            );
        }
    }

    public function testEventsCollectionCanBeExtended(): void
    {
        $crawler = $this->openHomepageBuilder();

        $prototypes = $crawler->filter('[data-collection][data-prototype]');
        $trouve = false;
        foreach ($prototypes as $noeud) {
            $prototype = html_entity_decode((string) $noeud->getAttribute('data-prototype'), ENT_QUOTES | ENT_HTML5);
            if (str_contains($prototype, 'menu_courses')) {
                $trouve = true;
                $this->assertStringContainsString('<input', $prototype, 'Le prototype doit contenir du vrai HTML.');
                $this->assertStringContainsString('type="date"', $prototype, 'La date doit être saisie avec un sélecteur de date.');
            }
        }

        $this->assertTrue($trouve, 'La collection d\'événements doit exposer un prototype pour ajouter une date.');
    }

    public function testDateFieldUsesAJsonSafeStringFormat(): void
    {
        $crawler = $this->openHomepageBuilder();
        $champ = $crawler->filter('input[type="date"]')->first();

        $this->assertGreaterThan(0, $champ->count(), 'Au moins un champ date doit être rendu.');
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', (string) $champ->attr('value'));
    }
}
