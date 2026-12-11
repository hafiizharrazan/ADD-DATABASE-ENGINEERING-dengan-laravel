@extends('praktikum.auth.layout')

@section('praktikum-auth')
    <section>
        <h1>{{ $post->title }}</h1>
        <p><small>Oleh {{ $post->author->name }}</small></p>
        <p style="white-space: pre-wrap">{{ $post->body }}</p>
        @can('update', $post)
            <p><a href="{{ route('praktikum.auth.posts.edit', $post) }}">Edit pengumuman</a></p>
        @endcan
        @can('delete', $post)
            <form method="POST" action="{{ route('praktikum.auth.posts.destroy', $post) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus pengumuman</button>
            </form>
        @endcan
    </section>
@endsection