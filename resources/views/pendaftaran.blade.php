@extends('layout')

@section('content')
    <div class="container mt-3">
        <div class="card shadow mb-2">
            <form action="{{ url('/pendaftaran') }}" method="post">
                @csrf
                @method('post')
                <div class="card-header bg-primary">
                    <span class="text-white h4">Form Pendaftaran</span>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap">
                    </div>
                    <div class="row mb-2">
                        <input type="text" class="form-control" name="email" placeholder="E-mail">
                    </div>
                    <div class="row mb-2">
                        <input type="password" class="form-control" name="password" placeholder="Password">
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-sm btn-primary" type="submit">Daftar</button>
                </div>
            </form>
        </div>
        
    </div>
@endsection
