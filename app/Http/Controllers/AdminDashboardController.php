<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Dessert;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Enterprise Dashboard Overview (/admin/dashboard).
     */
    public function index(): View
    {
        $desserts = Dessert::query()->orderByDesc('id_dessert')->get();

        $totalMenus = $desserts->count();
        $totalCategories = $desserts->pluck('kategori')->unique()->count();
        $averagePrice = $totalMenus > 0 ? (int) round($desserts->avg('harga')) : 0;
        $unreadMessages = ContactMessage::query()->where('is_read', false)->count();

        // Chart 1: Jumlah Menu per Kategori
        $categoryLabels = [];
        $categoryCounts = [];
        foreach (Dessert::CATEGORIES as $cat) {
            $categoryLabels[] = $cat;
            $categoryCounts[] = $desserts->where('kategori', $cat)->count();
        }

        // Chart 2: Perbandingan Harga Top Menu Dessert
        $sortedByPrice = $desserts->sortByDesc('harga')->take(8)->values();
        $priceLabels = $sortedByPrice->pluck('nama_dessert')->all();
        $priceValues = $sortedByPrice->pluck('harga')->map(fn ($v) => (int) $v)->all();

        $latestDesserts = $desserts->take(5);
        $latestMessages = ContactMessage::query()->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMenus',
            'totalCategories',
            'averagePrice',
            'unreadMessages',
            'categoryLabels',
            'categoryCounts',
            'priceLabels',
            'priceValues',
            'latestDesserts',
            'latestMessages'
        ));
    }
}
