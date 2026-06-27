@extends('layouts.app')
@section('title','Edit Buku')
@section('page_title','Edit Buku')
@section('page_description','Perbarui metadata buku dan stok perpustakaan.')
@section('content')
@include('page.buku.form', ['action'=>route('buku.update',$data->id), 'method'=>'PUT', 'data'=>$data])
@endsection
