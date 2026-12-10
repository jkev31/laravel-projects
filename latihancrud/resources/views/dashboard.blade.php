@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
    <h2>Dashboard</h2>
    <p>Selamat datang kembali, {{ auth()->user()->name }}.</p>
@endsection