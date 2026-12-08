@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
    <h1>Daftar</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Nama <input name="name" value="{{ old('name') }}" required></label>
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Password (min. 8) <input type="password" name="password" required></label>
        <label>Ulangi Password <input type="password" name="password_confirmation" required></label>
        <button>Daftar</button>
    </form>
@endsection
