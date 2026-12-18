<?php

namespace App\Http\Controllers;

class OnboardingController extends Controller
{
    public function splash()
    {
        if (session()->has('pengguna')) {
            return redirect('/'.session('role'));
        }

        return view('onboarding.splash');
    }

    public function langkah(int $nomor)
    {
        $daftar = config('onboarding.langkah');

        abort_unless(isset($daftar[$nomor - 1]), 404);

        return view('onboarding.langkah', [
            'nomor' => $nomor,
            'total' => count($daftar),
            'isi' => $daftar[$nomor - 1],
        ]);
    }
}