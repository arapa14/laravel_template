@extends('components.layout')

@section('title', 'Data Siswa')

@section('content')
    <x-card :jumlah="$jumlah" :aktif="$aktif" :tidakAktif="$tidakAktif" :jumlahKelas="$jumlahKelas" />
    <x-table :siswas="$siswas" />
    <x-pagination :data="$siswas"/>
@endsection
