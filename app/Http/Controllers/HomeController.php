<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function profil()
    {
        return view('profil');
    }

    public function informasi()
    {
        return view('informasi');
    }

    public function store(Request $request)
    {
        $user = new User();
        // $user->nama       = $request->nama;
        // $user->email      = $request->email;
        // $user->password   = $request->password;
        $user['nama']     = $request->nama;
        $user['email']    = $request->email;
        $user['password'] = $request->password;
        $user['role']     = 'pendaftar';

        $user->save();

        return redirect('/pendaftaran');
    }

    public function pendaftaran()
    {
        $data['users'] = User::all();
        return view('pendaftaran', $data);
    }

    public function list_akun()
    {
        $data['users'] = User::all();
        return view('list_akun', $data);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect('/akun');
    }

    public function edit_akun($id)
    {
        $data['user'] = User::find($id);
        return view('edit_akun', $data);
    }

    public function update_akun(Request $request, $id)
    {
        $user = User::find($id);
        
        if ($request->password == null) {
            $user['nama']  = $request->nama;
            $user['email'] = $request->email;

            $user->update();
        } else {
            $user['nama']     = $request->nama;
            $user['email']    = $request->email;
            $user['password'] = $request->password;

            $user->update();
        }

        return redirect('/akun');

    }
}
