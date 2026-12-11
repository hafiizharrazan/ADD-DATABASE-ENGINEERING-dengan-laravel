@extends('praktikum.auth.layout')

@section('praktikum-auth')
    <section>
        <h1>Praktikum Authentication &amp; Authorization</h1>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" autocomplete="username" required>
            </label>
            <label>Kata sandi
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <label><span><input type="checkbox" name="remember" value="1"> Ingat saya</span></label>
            <button type="submit">Masuk</button>
        </form>
        @foreach ($errors->all() as $error)
            <p class="error" role="alert">{{ $error }}</p>
        @endforeach
    </section>
@endsection
