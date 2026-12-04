@extends('layouts.app')
@section('content')
<h2>Dashboard</h2>
<p>Anda login sebagai {{ auth()->user()->role }}.</p>
<p>Menu akan bertambah mengikuti pertemuan praktikum.</p>
@endsection