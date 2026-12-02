<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    public function index()
    {
        $response = Http::get(
            'https://www.emsifa.com/api-wilayah-indonesia/v2/provinces.json'
        )->throw();

        $json = $response->json();

        $daftar = $json['data'];
        $jumlah = count($daftar);

        return view('teknisi.wilayah', compact('daftar', 'jumlah'));
    }
}