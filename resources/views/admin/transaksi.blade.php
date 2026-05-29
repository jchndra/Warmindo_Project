@extends('layouts.master')

@section('judul_halaman', 'Sistem Kasir Transaksi')

@section('konten')
    <div class="row">
        <div class="col-12">
            @if (session('sukses'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('sukses') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> {{ session('error') }}</div>
            @endif
        </div>
    </div>

    <div class="row">
        @foreach ($menus as $m)
            <div class="col-md-3">
                <div class="card card-outline card-primary">
                    <div class="card-header text-center">
                        <h5 class="card-title m-0"><b>{{ $m->nama_menu }}</b></h5>
                    </div>
                    <div class="card-body text-center p-2">
                        <span class="badge badge-info">{{ $m->kategori }}</span>
                        <h4 class="mt-2 text-success">Rp {{ number_format($m->harga, 0, ',', '.') }}</h4>
                        <p class="text-muted mb-2">Sisa Stok: <b>{{ $m->stok }}</b></p>

                        <hr class="mt-0 mb-2">

                        <form action="/admin/transaksi/pesan/{{ $m->id }}" method="POST">
                            @csrf
                            <div class="input-group input-group-sm mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Qty</span>
                                </div>
                                <input type="number" name="jumlah" class="form-control text-center" value="1"
                                    min="1" max="{{ $m->stok }}" required>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-shopping-cart"></i>
                                        Pesan</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
