<?php
// app/Http/Controllers/BiodataController.php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index()
    {
        $user = [
            'nama_user' => 'Dhito Afrian',
            'email_user' => 'dhitoafrian232@gmail.com',
            'sekolah_user' => 'SMK YAPPI WONOSARI',
            'jurusan_user' => 'Rekayasa Perangkat Lunak',
            'alamat_user' => 'Tegallawas, Jatimulyo, Dlingo, Bantul'
        ];

        $biodata = [
            'pendidikan' => 'Saya siswa SMK YAPPI WONOSARI yang sedang magang PKL di <strong>Watulintang Media</strong>.',
            'tujuan' => 'Ingin memahami dalam isi <strong>Dunia IT</strong> dan membangun dan bersaing di bidang <strong>Teknologi</strong>'
        ];

        $hobby = [
            'coding' => 'Senang belajar bahasa pemrograman dan bikin project kecil dan ketertarikan kepada kode serta struktur logika.',
            'belajar' => 'Saya menyukai belajar dengan arah yang jelas, karena dengan belajar membuat diriku berpikir lebih dalam.',
            'olahraga' => 'Olahraga angkat beban 5x seminggu, karena olahraga membuat saya jauh lebih bugar dan sehat.'
        ];

        $skills_sudah = [
            'HTML & CSS & JS',
            'JavaScript DOM',
            'PHP Dasar',
            'Prompt Engineering',
            'Manajemen Emosional',
        ];

        $skills_belajar = [
            'Laravel',
            'React Js',
            'Tailwind',
        ];

        $portfolio = [
            [
                'title' => '📑 Website Todo-list',
                'image' => 'todo-app.png',
                'description' => 'Todo list sederhana menggunakan HTML, Tailwind, dan JavaScript',
                'link' => '#'
            ],
            [
                'title' => '📖 Library Management System',
                'image' => 'library.png',
                'description' => 'E-Library sederhana dengan login simpel dan memudahkan pencarian buku',
                'link' => '#'
            ],
            [
                'title' => '➕ CRUD',
                'image' => 'crud.png',
                'description' => 'CRUD sederhana yang datanya di simpan ke Array JSON',
                'link' => '#'
            ],
        ];

        // Tambah posts dari database
        $posts = Post::where('is_published', true)->latest()->get();

        return view('biodata', compact('user', 'biodata', 'hobby', 'skills_sudah', 'skills_belajar', 'portfolio', 'posts'));
    }
}
