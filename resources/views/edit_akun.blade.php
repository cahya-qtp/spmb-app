@extends('layout')

@section('content')
    <div class="container mt-3">
        <div class="card shadow mb-2">
            <form action="{{ url('/akun/' . $user->id) }}" method="post">
                @csrf
                @method('put')
                <div class="card-header bg-primary">
                    <span class="text-white h4">Form Edit Akun</span>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <input type="text" class="form-control" name="nama" value="{{ $user->nama }}">
                    </div>
                    <div class="row mb-2">
                        <input type="text" class="form-control" name="email" value="{{ $user->email }}">
                    </div>
                    <div class="row mb-2">
                        <input type="password" class="form-control" name="password" value="{{ $user->password }}">
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-sm btn-primary" type="submit">Update</button>
                </div>
            </form>
        </div>

    </div>
@endsection
