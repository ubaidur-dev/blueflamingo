<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use CmsBuilder\Services\Models\Service;

class ServiceController extends Controller
{
    public function show(string $slug)
    {
        $service = Service::with(['category', 'packages' => fn ($query) => $query->where('is_active', true)])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('front.service-detail', compact('service'));
    }
}
