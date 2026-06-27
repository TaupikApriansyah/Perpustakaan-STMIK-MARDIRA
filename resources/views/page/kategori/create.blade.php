@extends('layouts.app')
@section('title','Tambah Kategori')
@section('page_title','Tambah Kategori Buku')
@section('page_description','Tambahkan kategori agar buku dapat dikelompokkan sesuai kebutuhan perpustakaan.')
@section('content')
@include('page.kategori.form', ['action'=>route('kategori.store'), 'method'=>'POST', 'category'=>null])
@endsection
