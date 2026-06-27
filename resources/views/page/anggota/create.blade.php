@extends('layouts.app')
@section('title','Tambah Mahasiswa')
@section('page_title','Tambah Mahasiswa')
@section('page_description','Input data mahasiswa agar KTM dapat discan untuk login, absensi, peminjaman, dan pengembalian.')
@section('content')
@include('page.anggota.form', ['action'=>route('anggota.store'), 'method'=>'POST', 'data'=>null])
@endsection
