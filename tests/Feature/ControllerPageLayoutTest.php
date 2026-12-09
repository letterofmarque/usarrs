<?php

declare(strict_types=1);

use Marque\Usarrs\Tests\TestUser;

/*
 * #11230: the four auth pages rendered by plain controllers, not Livewire.
 * They used to return view(...)->layout(...), which is Livewire's macro and
 * only takes effect when Livewire renders a full-page component, so Laravel
 * served the bare fragment: no <html>, no <head>, no CSS. The other auth tests
 * only looked for the heading text, which the fragment has too.
 */
dataset('controller pages', [
    'forgot password' => [fn () => test()->get(route('password.request'))],
    'reset password' => [fn () => test()->get(route('password.reset', ['token' => 'a-token']))],
    'magic link sent' => [fn () => test()->get(route('magic-link.sent'))],
    'verify email notice' => [fn () => test()->actingAs(TestUser::factory()->unverified()->create())->get(route('verification.notice'))],
]);

test('a controller-rendered auth page renders inside usarrs.layout', function (Closure $visit) {
    $visit()
        ->assertOk()
        ->assertSee('<!DOCTYPE html>', escape: false)
        ->assertSee('<title>Test Layout</title>', escape: false);
})->with('controller pages');

test('a controller-rendered auth page follows a changed usarrs.layout', function (Closure $visit) {
    config(['usarrs.layout' => 'usarrs-test::layouts.alternate']);

    $visit()
        ->assertOk()
        ->assertSee('<title>Alternate Layout</title>', escape: false)
        ->assertDontSee('<title>Test Layout</title>', escape: false);
})->with('controller pages');

test('a controller-rendered auth page renders inside deck\'s layout on a stock install', function (Closure $visit) {
    $this->withoutVite();
    config(['usarrs.layout' => 'deck::layouts.app']);

    $visit()
        ->assertOk()
        ->assertSee('<!DOCTYPE html>', escape: false)
        ->assertSee('<meta name="csrf-token"', escape: false)
        ->assertSee('</html>', escape: false);
})->with('controller pages');
