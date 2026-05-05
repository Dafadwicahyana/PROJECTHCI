<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($request->username === '2401010841' && $request->password === 'Admin*123') {
            return redirect()->route('home');
        }

        return back()->with('error', 'Username atau password salah!');
    }

   public function home()
{
    $buku = [
        'Pengetahuan' => [
            ['judul' => 'Geografi', 'cover' => 'https://covers.openlibrary.org/b/id/8739161-M.jpg'],
            ['judul' => 'Ensiklopedi', 'cover' => 'https://covers.openlibrary.org/b/id/8231856-M.jpg'],
            ['judul' => 'Hari Akhir', 'cover' => 'https://covers.openlibrary.org/b/id/7222246-M.jpg'],
            ['judul' => 'Suku Pintar', 'cover' => 'https://covers.openlibrary.org/b/id/8406786-M.jpg'],
        ],
        'Novel' => [
            ['judul' => 'Pulang', 'cover' => 'https://covers.openlibrary.org/b/id/9255566-M.jpg'],
            ['judul' => 'Agnia', 'cover' => 'https://covers.openlibrary.org/b/id/8739165-M.jpg'],
            ['judul' => 'Bumi', 'cover' => 'https://covers.openlibrary.org/b/id/8231396-M.jpg'],
        ],
        'Teknologi' => [
            ['judul' => 'Teknologi AI', 'cover' => 'https://covers.openlibrary.org/b/id/8091016-M.jpg'],
            ['judul' => 'Pemrograman', 'cover' => 'https://covers.openlibrary.org/b/id/8739161-M.jpg'],
        ],
    ];

    return view('home', compact('buku'));
}

    public function masuk()
    {
        return view('masuk');
    }
    
    public function logout()
{
    return redirect()->route('login');
}

    public function signup()
    {
        return view('signup');
    }
}

