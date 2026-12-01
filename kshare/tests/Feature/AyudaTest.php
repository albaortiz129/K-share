<?php

namespace Tests\Feature;

use Tests\TestCase;

class AyudaTest extends TestCase
{
    public function test_help_pages_have_content_and_link_to_each_other(): void
    {
        $this->withoutVite()->get(route('nosotros'))->assertOk()
            ->assertSee('K-Share es un espacio para coleccionistas')
            ->assertSee(route('faq'))->assertSee(route('contacto'));
        $this->get(route('faq'))->assertOk()
            ->assertSee('Preguntas frecuentes')->assertSee('K-Share no procesa pagos')
            ->assertSee(route('listings.mine'))->assertSee(route('trades.mine'));
    }

    public function test_contact_only_shows_a_mail_link_when_the_support_address_is_valid(): void
    {
        $this->withoutVite();
        config(['services.support.address' => null]);
        $this->get(route('contacto'))->assertOk()
            ->assertSee(route('messages.index'))->assertSee(route('faq'))->assertDontSee('mailto:');

        config(['services.support.address' => 'ayuda@example.test']);
        $this->get(route('contacto'))->assertOk()->assertSee('mailto:ayuda@example.test');

        config(['services.support.address' => 'no-es-un-correo']);
        $this->get(route('contacto'))->assertOk()->assertDontSee('mailto:');
    }
}
