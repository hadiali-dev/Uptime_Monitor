<?php

namespace App\Http\Controllers;

use App\Models\StatusPage;
use Illuminate\View\View;

class PublicStatusPageController extends Controller
{
    public function show(string $slug): View
    {
        $statusPage = StatusPage::where('slug', $slug)
            ->firstOrFail();

        $monitors = $statusPage->monitors()
            ->with(['incidents' => function ($query) {
                $query->latest('started_at')->limit(5);
            }])
            ->get();

        return view('status-pages.public', [
            'statusPage' => $statusPage,
            'monitors' => $monitors,
        ]);
    }
}
