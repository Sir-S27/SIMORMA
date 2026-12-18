@extends('layouts.app')

@section('title', $judul)

@section('content')
    <x-ui.page-header :judul="$judul" sub="Halaman ini sedang dalam pengerjaan." />

    <x-ui.empty judul="Belum ada tampilan" sub="Desain halaman ini sudah ada di Figma dan akan dibuat setelah Dashboard." />
@endsection
