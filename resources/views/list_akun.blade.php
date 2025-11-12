@extends('layout')
@section('content')
    <div class="container mt-3">
        <h3>List Akun Pendaftar</h3>
        <table class="table table-striped">
            <tr>
                <th>#</th>
                <th>Nama User</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
            @forelse ($users as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->email }}</td>
                    <td>
                        <a href="{{ url('/akun/'.$item->id) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ url('/akun/' . $item->id) }}" method="post" class="d-inline">
                            @method('delete')
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="4">Data masih kosong....</td>
                </tr>
            @endforelse
        </table>
    </div>
@endsection
