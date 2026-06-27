@extends('layouts.app')
@section('title','Edit Kategori')
@section('page_title','Edit Kategori Buku')
@section('page_description','Perbarui nama, deskripsi, atau status kategori buku.')
@section('content')
@include('page.kategori.form', ['action'=>route('kategori.update', $category->id), 'method'=>'PUT', 'category'=>$category])
@endsection
