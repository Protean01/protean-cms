<?php

namespace App\View\Composers;

use App\Models\Menu;
use App\Models\Website;
use Illuminate\View\View;

class PublicComposer
{
    public function compose(View $view): void
    {
        $website = Website::first();

        $navMenu = Menu::where('location', 'main')
            ->where('status', 'active')
            ->with(['items' => function ($q) {
                $q->where('status', 'active')
                    ->orderBy('sort_order')
                    ->with([
                        'page',
                        'children' => function ($q) {
                            $q->where('status', 'active')->orderBy('sort_order')->with('page');
                        },
                    ]);
            }])
            ->first();

        $footerMenu = Menu::where('location', 'footer')
            ->where('status', 'active')
            ->with(['items' => function ($q) {
                $q->where('status', 'active')->orderBy('sort_order')->with('page');
            }])
            ->first();

        $view->with(compact('website', 'navMenu', 'footerMenu'));
    }
}
