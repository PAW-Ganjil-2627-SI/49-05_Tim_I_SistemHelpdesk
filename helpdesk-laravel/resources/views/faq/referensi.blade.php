@extends('layouts.app')

@section('title', 'Referensi Panduan IT - IT Helpdesk System')
@section('topbar-title', 'Modul Knowledge Base / FAQ')
@section('menu-faq', 'active')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Referensi Panduan & Dokumentasi IT</h2>
        <p class="text-github-muted mb-0">
            Total referensi ditemukan dari Open Library API: <strong>{{ number_format($totalDitemukan) }}</strong> judul
        </p>
    </div>
    <a href="{{ route('faq.daftar') }}" class="btn btn-outline-gold">Kembali ke FAQ</a>
</div>

<div class="card card-custom shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-github mb-0"
                style="--bs-table-bg: transparent; --bs-table-color: inherit;">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Judul Buku / Referensi</th>
                        <th>Penulis</th>
                        <th style="width: 140px;">Tahun Terbit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarBuku as $index => $item)
                    <tr>
                        <td class="text-github-muted">{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $item['title'] ?? '-' }}</td>
                        <td class="text-github-muted">
                            {{ isset($item['author_name']) ? implode(', ', $item['author_name']) : 'Tidak diketahui' }}
                        </td>
                        <td><span class="badge badge-gold">{{ $item['first_publish_year'] ?? '-' }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-github-muted py-4">Data referensi tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection