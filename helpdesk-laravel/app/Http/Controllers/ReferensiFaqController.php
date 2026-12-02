<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ReferensiFaqController extends Controller
{
    public function index()
    {
        $response = Http::withoutVerifying()->get('https://openlibrary.org/search.json', [
            'q' => 'computer network',
            'limit' => 10,
        ]);

        $json = $response->json();
        $totalDitemukan = $json['numFound'] ?? 0;
        $daftarBuku = $json['docs'] ?? [];

        return view('faq.referensi', compact('totalDitemukan', 'daftarBuku'));
    }
}
