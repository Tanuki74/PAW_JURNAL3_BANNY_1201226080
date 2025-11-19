<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // ==================2==================
        // - Buat object mahasiswa dengan data dummy (nama, nim, email, jurusan, fakultas, foto)
        // - Kirim object tersebut ke view 'profil'
       $mahasiswa = (object) [
            'nama' => 'Banny Juanda',
            'nim' => '1201226080',
            'email' => 'bannyjuanda@gmail.com',
            'jurusan' => 'Sistem Informasi',
            'fakultas' => 'Fakultas Rekayasa Industri',
            'foto' => 'https://via.placeholder.com/150'
        ];
        return view('profil', compact('mahasiswa'));
    }
}
