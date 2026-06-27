@extends('layouts.app')
@section('title','Tambah Buku')
@section('page_title','Tambah Buku')
@section('page_description','Input koleksi buku dan stok perpustakaan.')
@section('content')
@include('page.buku.form', ['action'=>route('buku.store'), 'method'=>'POST', 'data'=>null])
@endsection
