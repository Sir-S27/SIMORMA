<?php

namespace App\Http\Controllers;

/** Halaman sementara untuk menu yang desainnya belum dikerjakan. */
class PlaceholderController extends Controller
{
    public function __invoke(string $role, string $halaman)
    {
        return view('placeholder', ['judul' => ucfirst(str_replace('-', ' ', $halaman))]);
    }
}
