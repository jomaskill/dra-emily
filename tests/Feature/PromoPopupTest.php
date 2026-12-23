<?php

use Illuminate\Support\Facades\Date;

/**
 * Guards the first-visit campaign popup on the homepage: it shows while the
 * campaign runs, links the artwork to WhatsApp and disappears on its own
 * once the end date has passed.
 */
beforeEach(function () {
    config()->set('clinic.promo', [
        'key' => 'campanha-teste',
        'ends' => '2026-12-15',
        'image' => 'og-image.jpg',
        'width' => 1200,
        'height' => 630,
        'alt' => 'Campanha de teste',
        'whatsapp_message' => 'Olá! Vi a campanha no site.',
    ]);
});

it('shows the campaign popup on the homepage while the campaign runs', function () {
    Date::setTestNow('2026-12-15 23:00:00');

    $html = $this->get('/')->assertOk()->getContent();

    expect($html)->toContain('id="promo-popup"')
        ->and($html)->toContain('data-promo-key="'.config('clinic.promo.key').'"')
        ->and($html)->toContain('https://wa.me/'.config('clinic.whatsapp').'?text=')
        ->and($html)->toContain('og-image');
});

it('hides the popup after the campaign ends', function () {
    Date::setTestNow('2026-12-16 08:00:00');

    $this->get('/')->assertOk()->assertDontSee('id="promo-popup"', false);
});

it('hides the popup when no end date is set', function () {
    config()->set('clinic.promo.ends', '');

    $this->get('/')->assertOk()->assertDontSee('id="promo-popup"', false);
});

it('hides the popup when the campaign has no artwork', function () {
    Date::setTestNow('2026-12-10 10:00:00');
    config()->set('clinic.promo.image', '');

    $this->get('/')->assertOk()->assertDontSee('id="promo-popup"', false);
});

it('keeps the popup off the other pages', function () {
    Date::setTestNow('2026-12-10 10:00:00');

    $this->get('/procedimentos/flacidez-facial')->assertOk()->assertDontSee('id="promo-popup"', false);
});
