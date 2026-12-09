<?php

declare(strict_types=1);

namespace Marque\Usarrs\Support;

use Illuminate\View\View;

/**
 * A page a plain controller renders, wrapped in usarrs.layout.
 *
 * view(...)->layout(...) looks like the way to do this and isn't: layout() is
 * Livewire's macro, and Livewire only reads it when it renders a full-page
 * component. Returned from a controller, Laravel renders the view itself and
 * the layout is never applied, so the page went out as a bare fragment with
 * no <html> or <head> (#11230). This wraps it the way Livewire wraps a page
 * component: the layout as a Blade component, the page in its default slot.
 */
final class LayoutPage
{
    /**
     * @param  array<string, mixed>  $data
     */
    public static function view(string $view, array $data = []): View
    {
        return view('usarrs::partials.layout-page', [
            ...$data,
            'usarrsLayout' => config('usarrs.layout', 'deck::layouts.app'),
            'usarrsPage' => $view,
        ]);
    }
}
