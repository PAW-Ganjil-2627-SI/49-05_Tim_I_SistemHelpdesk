@extends('layouts.app')

@section('title', 'Wilayah Penugasan Teknisi')
@section('topbar-title', 'Wilayah Penugasan Teknisi')
@section('menu-teknisi', 'active')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Wilayah Penugasan Teknisi</h2>
            <p>Informasi wilayah untuk referensi penugasan teknisi.</p>
        </div>

        <a href="{{ route('teknisi.daftar') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Total Provinsi</h5>
            <h2>{{ $jumlah }}</h2>
            <small>Sumber: API Wilayah Indonesia</small>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <h5 class="mb-3">Daftar Wilayah Indonesia</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Provinsi</th>
                            <th>Nama Provinsi</th>
                            <th>Ibu Kota</th>
                            <th>Jumlah Penduduk</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($daftar as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['id'] }}</td>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['capital'] }}</td>
                                <td>
                                    {{ number_format($item['population'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection