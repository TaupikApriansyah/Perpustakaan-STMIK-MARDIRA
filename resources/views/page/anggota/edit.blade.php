@extends('layouts.app')
@section('title','Edit Mahasiswa')
@section('page_title','Edit Mahasiswa')
@section('page_description','Perbarui identitas mahasiswa agar hasil scan KTM tetap cocok dengan database.')
@section('content')
@include('page.anggota.form', ['action'=>route('anggota.update',$data->id), 'method'=>'PUT', 'data'=>$data])
@endsection
