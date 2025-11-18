@extends('layouts.app')

@section('content')

<style>
    .table-container {
        background: #ffffff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        animation: fadeIn .4s ease;
    }

    .table thead {
        background: #ff8fab !important;
        color: #fff;
        font-weight: 600;
    }

    .btn-primary {
        background: #ff5c8a !important;
        border: none;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: #ff3f74 !important;
    }

    .btn-warning {
        border-radius: 10px;
        font-weight: 600;
    }
    .btn-danger {
        border-radius: 10px;
        font-weight: 600;
    }

    img {
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    }

    h3.title {
        font-weight: 700;
        color: #3d003e;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

<a href="{{ route('menus.create') }}" class="btn btn-primary mb-3 px-4 py-2">
    + Tambah Menu
</a>

<div class="table-container">

<table class="table table-bordered table-striped text-center align-middle">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Foto</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($menus as $menu)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td class="fw-semibold text-dark">
                {{ $menu->nama_menu }}
            </td>

            <td>
                @if($menu->foto)
                    <img src="{{ asset('storage/'.$menu->foto) }}" width="80">
                @else
                    <small class="text-muted fst-italic">Tidak ada foto</small>
                @endif
            </td>

            <td class="fw-bold text-danger">
                Rp {{ number_format($menu->harga, 0, ',', '.') }}
            </td>

            <td>
                <a href="{{ route('menus.edit', $menu->id) }}"
                   class="btn btn-warning btn-sm px-3">
                    Edit
                </a>

                <form action="{{ route('menus.destroy', $menu->id) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Yakin hapus?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm px-3">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>

@endsection
