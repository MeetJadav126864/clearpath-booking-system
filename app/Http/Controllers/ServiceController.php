<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = $request->string('category')->trim()->toString();

        $allCategories = Service::active()
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $query = Service::active()
            ->withCount('bookings')
            ->orderBy('category')
            ->orderBy('name');

        if ($activeCategory !== '') {
            $query->where('category', $activeCategory);
        }

        $groupedServices = $query->get()->groupBy('category');

        return view('services.index', [
            'groupedServices' => $groupedServices,
            'categories' => $allCategories,
            'activeCategory' => $activeCategory,
        ]);
    }
}
