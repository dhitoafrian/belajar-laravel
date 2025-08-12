<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index() {
        $data = ['nama_user' => 'Dhito Afrian',
         'email_user' => 'dhitoafrian232@gmail.com',
         'sekolah_user' => 'SMK YAPPI WONOSARI',
         'jurusan_user' => 'Rekayasa Perangkat Lunak',
         'alamat_user' => 'Tegallawas, Jatimulyo, Dlingo, Bantul'
        ];
        return view('biodata', compact('data'));
    }
}
