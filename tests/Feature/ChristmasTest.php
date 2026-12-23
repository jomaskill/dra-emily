<?php

use Illuminate\Support\Facades\Date;

/**
 * Guards the Christmas artwork on the homepage: it goes up and comes down on
 * its own, on the clinic's calendar, and stays off the other pages.
 */
beforeEach(function () {
    config()->set('clinic.christmas', ['starts' => '2026-12-01', 'ends' => '2027-01-04']);
});

it('shows the Christmas artwork during the season', function (string $moment) {
    Date::setTestNow(Date::parse($moment, 'America/Sao_Paulo'));

    $this->get('/')
        ->assertOk()
        ->assertSee('id="natal"', false)
        ->assertSee('id="banner-natal"', false)
        ->assertSee('christmas-sway', false);
})->with(['2026-12-01 00:00:00', '2026-12-25 12:00:00', '2027-01-04 23:59:00']);

it('hides the Christmas artwork outside the season', function (string $moment) {
    Date::setTestNow(Date::parse($moment, 'America/Sao_Paulo'));

    $this->get('/')
        ->assertOk()
        ->assertDontSee('id="natal"', false)
        ->assertDontSee('id="banner-natal"', false)
        ->assertDontSee('christmas-sway', false);
})->with(['2026-11-30 23:59:00', '2027-01-05 00:00:00']);

it('keeps the Christmas artwork off the other pages', function () {
    Date::setTestNow('2026-12-25 12:00:00');

    $this->get('/procedimentos/flacidez-facial')->assertOk()->assertDontSee('id="natal"', false);
});
