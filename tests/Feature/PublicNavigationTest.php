<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_navigation_links_to_public_information_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('FAQ')
            ->assertSee(route('pages.about'), false)
            ->assertSee(route('pages.faq'), false)
            ->assertSee(route('pages.contact'), false)
            ->assertSee(route('pages.privacy'), false)
            ->assertSee(route('pages.terms'), false)
            ->assertSee('faq-accordion-button');
    }

    public function test_public_information_pages_and_contact_details_are_available(): void
    {
        foreach ([
            'pages.about' => 'Tentang Kami',
            'pages.categories' => 'Kategori',
            'pages.contact' => 'Kontak',
            'pages.faq' => 'Pertanyaan Umum',
            'pages.pricing' => 'Paket Belajar',
            'pages.privacy' => 'Kebijakan Privasi',
            'pages.terms' => 'Syarat & Ketentuan',
        ] as $route => $heading) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee($heading);
        }

        $this->get(route('pages.contact'))
            ->assertSee('082314178912')
            ->assertSee('WhatsApp')
            ->assertSee('https://wa.me/6282314178912', false)
            ->assertSee('https://www.instagram.com/mynamesynzx/')
            ->assertSee('https://www.facebook.com/profile.php?id=100086977506337&amp;locale=id_ID', false);
    }
}
