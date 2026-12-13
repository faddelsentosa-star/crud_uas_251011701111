<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Dessert;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    /**
     * Halaman Beranda (/) — Luxury Corporate & Hospitality Homepage.
     */
    public function index(): View
    {
        $companyProfile = CompanyProfile::current();
        $signatureDesserts = Dessert::query()->orderByDesc('id_dessert')->take(6)->get();
        $allDesserts = Dessert::query()->get();

        $totalMenus = $allDesserts->count();
        $totalCategories = $allDesserts->pluck('kategori')->unique()->count();
        $availableCount = $allDesserts->where('status', 'Tersedia')->count();
        $testimonials = Testimonial::query()->latest()->get();

        return view('public.home', compact(
            'companyProfile',
            'signatureDesserts',
            'totalMenus',
            'totalCategories',
            'availableCount',
            'testimonials'
        ));
    }

    /**
     * Halaman Profil Perusahaan & About Us (/about).
     */
    public function about(): View
    {
        $companyProfile = CompanyProfile::current();
        $totalMenus = Dessert::query()->count();
        $totalCategories = Dessert::query()->distinct('kategori')->count('kategori');

        $leadershipTeam = [
            [
                'name' => 'Chef Armand Wijaya',
                'role' => 'Executive Pastry Chef & Culinary Director',
                'photo' => 'images/chef-executive.jpg',
                'bio' => 'Berpengalaman lebih dari 12 tahun di dapur hotel bintang lima dan atelier Paris, memimpin riset resep serta kurasi bahan premium Crème & Co.',
            ],
            [
                'name' => 'Chef Camille Pranata',
                'role' => 'Head Chocolatier & Viennoiserie',
                'photo' => 'images/chef-head.jpg',
                'bio' => 'Spesialis tempering cokelat couverture Belgia dan teknik laminasi mentega Prancis untuk menghasilkan tekstur croissant dan éclair sempurna.',
            ],
            [
                'name' => 'Muhammad Fadel Sentosa',
                'role' => 'Founder & Director of Hospitality (NIM 251011701111)',
                'photo' => 'images/profile-fadel.jpg',
                'bio' => 'Pendiri Crème & Co. Patisserie sekaligus mahasiswa Sistem Informasi UNPAM (03SIFM001) yang memadukan layanan hospitality premium dan inovasi sistem digital.',
            ],
        ];

        return view('public.about', compact(
            'companyProfile',
            'totalMenus',
            'totalCategories',
            'leadershipTeam'
        ));
    }

    /**
     * Halaman Katalog Menu Lengkap (/menu) dengan search, kategori, status, dan pengurutan harga.
     */
    public function menu(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));
        $selectedStatus = trim((string) $request->query('status', ''));
        $sort = trim((string) $request->query('sort', 'terbaru'));

        $query = Dessert::query();

        if ($selectedCategory !== '' && $selectedCategory !== 'Semua') {
            $query->where('kategori', $selectedCategory);
        }

        if (in_array($selectedStatus, ['Tersedia', 'Habis'], true)) {
            $query->where('status', $selectedStatus);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_dessert', 'like', "%{$search}%")
                    ->orWhere('komposisi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi_singkat', 'like', "%{$search}%");
            });
        }

        match ($sort) {
            'termurah' => $query->orderBy('harga', 'asc')->orderByDesc('id_dessert'),
            'termahal' => $query->orderBy('harga', 'desc')->orderByDesc('id_dessert'),
            default => $query->orderByDesc('id_dessert'),
        };

        $desserts = $query->get();
        $categories = Dessert::CATEGORIES;

        return view('public.menu', compact(
            'desserts',
            'categories',
            'search',
            'selectedCategory',
            'selectedStatus',
            'sort'
        ));
    }

    /**
     * Halaman Detail 1 Menu Dessert (/menu/{dessert}).
     */
    public function showMenu(Dessert $dessert): View
    {
        $relatedDesserts = Dessert::query()
            ->where('id_dessert', '!=', $dessert->id_dessert)
            ->orderByDesc('id_dessert')
            ->take(3)
            ->get();

        return view('public.menu-detail', compact('dessert', 'relatedDesserts'));
    }

    /**
     * Halaman Galeri Showcase (/gallery) dengan filter kategori dan lightbox.
     */
    public function gallery(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('kategori', ''));
        $query = Dessert::query()->orderByDesc('id_dessert');

        if ($selectedCategory !== '' && $selectedCategory !== 'Semua') {
            $query->where('kategori', $selectedCategory);
        }

        $desserts = $query->get();
        $categories = Dessert::CATEGORIES;

        return view('public.gallery', compact('desserts', 'categories', 'selectedCategory'));
    }

    /**
     * Halaman Kontak & Reservasi (/contact).
     */
    public function contact(): View
    {
        $companyProfile = CompanyProfile::current();

        return view('public.contact', compact('companyProfile'));
    }

    /**
     * Simpan pesan dari halaman Kontak ke tabel contact_messages.
     */
    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pengirim' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subjek' => ['required', 'string', 'min:4', 'max:180'],
            'pesan' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'nama_pengirim.required' => 'Nama lengkap wajib diisi.',
            'nama_pengirim.min' => 'Nama lengkap minimal 2 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'subjek.required' => 'Subjek pesan wajib diisi.',
            'subjek.min' => 'Subjek pesan minimal 4 karakter.',
            'pesan.required' => 'Isi pesan atau detail reservasi wajib diisi.',
            'pesan.min' => 'Pesan minimal 10 karakter agar tim kami dapat memahami kebutuhan Anda.',
        ]);

        ContactMessage::create([
            'nama_pengirim' => $validated['nama_pengirim'],
            'email' => $validated['email'],
            'subjek' => $validated['subjek'],
            'pesan' => $validated['pesan'],
            'is_read' => false,
        ]);

        return redirect()
            ->route('contact')
            ->with('success', 'Terima kasih! Pesan Anda telah diterima tim hospitality Crème & Co. Patisserie.');
    }
}
