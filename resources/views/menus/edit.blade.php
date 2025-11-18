@extends('layouts.app')

@section('content')

<style>
    .card-custom {
        border-radius: 18px;
        border: none;
        padding: 25px;
        box-shadow: 0px 8px 20px rgba(0,0,0,0.08);
        background: #ffffff;
    }

    h4 {
        font-weight: 700;
        color: #0a1d3b;
        margin-bottom: 20px;
    }

    label {
        font-weight: 600;
        color: #0a1d3b;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px;
        border-color: #cfd8ff;
    }

    .btn-success {
        background: #4CAF8F;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
    }
    .btn-success:hover {
        background: #3e987b;
    }

    .btn-secondary {
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .preview-img {
        border-radius: 10px;
        border: 3px solid #eef3ff;
    }
</style>

<div class="card card-custom">
    <div class="card-body">

        <h4>Edit Menu 🍩</h4>

        <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" class="form-control" 
                       value="{{ old('nama_menu', $menu->nama_menu) }}">
                @error('nama_menu') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control"
                       value="{{ old('harga', $menu->harga) }}">
                @error('harga') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-3">
                <label>Foto</label><br>

                @if($menu->foto)
                    <img src="{{ asset('storage/'.$menu->foto) }}" width="120" class="mb-3 preview-img">
                @endif

                <input type="file" name="foto" class="form-control">
                @error('foto') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <button class="btn btn-success">Update</button>
            <a href="{{ route('menus.index') }}" class="btn btn-secondary ms-2">Kembali</a>

        </form>
    </div>
</div>

@endsection
