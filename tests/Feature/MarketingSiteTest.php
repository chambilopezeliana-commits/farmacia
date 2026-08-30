<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketingSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        BlogPost::create([
            'title' => 'Artículo de prueba',
            'slug' => 'articulo-de-prueba',
            'excerpt' => 'Resumen del artículo.',
            'body' => '<p>Contenido del artículo.</p>',
            'author' => 'Equipo',
            'category' => 'Consejos',
            'read_minutes' => 3,
            'published' => true,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_all_marketing_pages_are_public(): void
    {
        $pages = ['/', '/funciones', '/precios', '/nosotros', '/socios', '/contacto', '/faqs', '/blog', '/politica-de-privacidad'];

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_blog_post_can_be_viewed(): void
    {
        $this->get(route('blog.show', ['post' => 'articulo-de-prueba']))
            ->assertOk()
            ->assertSee('Artículo de prueba');
    }

    public function test_regional_page_renders_for_known_region(): void
    {
        $this->get(route('web.region', ['region' => 'la-paz']))
            ->assertOk()
            ->assertSee('La Paz');
    }

    public function test_unknown_region_page_returns_404(): void
    {
        $this->get(route('web.region', ['region' => 'niidea']))
            ->assertNotFound();
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post(route('web.contact.store'), [
            'name' => 'Cliente Prueba',
            'email' => 'cliente@prueba.com',
            'phone' => '555-0101',
            'subject' => 'Quiero una demo',
            'message' => 'Hola, necesito información.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'cliente@prueba.com',
            'subject' => 'Quiero una demo',
        ]);
    }

    public function test_newsletter_subscription_is_registered(): void
    {
        $this->post(route('web.newsletter'), ['email' => 'news@prueba.com'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'news@prueba.com']);
    }
}
