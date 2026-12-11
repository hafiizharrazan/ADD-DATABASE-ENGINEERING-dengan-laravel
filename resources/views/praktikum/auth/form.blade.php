@extends('praktikum.auth.layout')

@section('praktikum-auth')
    <section>
        <h1>{{ $post->exists ? 'Edit pengumuman' : 'Buat pengumuman' }}</h1>
        <form method="POST" action="{{ $post->exists ? route('praktikum.auth.posts.update', $post) : route('praktikum.auth.posts.store') }}" style="display: grid; max-width: 42rem">
            @csrf
            @if ($post->exists)
                @method('PUT')
            @endif
            <label>Judul
                <input name="title" value="{{ is_string(old('title', $post->title)) ? old('title', $post->title) : '' }}" maxlength="150" required>
            </label>
            <label>Isi pengumuman
                <textarea name="body" rows="6" maxlength="5000" required>{{ is_string(old('body', $post->body)) ? old('body', $post->body) : '' }}</textarea>
            </label>
            @foreach ($errors->all() as $error)
                <p class="error" role="alert">{{ $error }}</p>
            @endforeach
            <button type="submit">Simpan</button>
        </form>
    </section>
@endsection