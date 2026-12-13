<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AdminApiDocsController extends Controller
{
    /**
     * Halaman dokumentasi REST API & Live Tester di Enterprise Admin.
     */
    public function index(): View
    {
        return view('admin.api-docs.index');
    }
}
