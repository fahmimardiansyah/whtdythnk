@extends('layouts.app')

@section('Title', 'Kirim Artikel Baru')

@section('content')
<div class="container py-5">

    <h2 class="mb-4">Kirim Artikel Baru</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('article.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- title --}}
        <div class="form-group mb-3">
            <label>Judul Artikel</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        {{-- category --}}
        <div class="form-group mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- tags --}}
        <div class="form-group mb-3">
            <label>Tags</label><br>
            @foreach($tags as $tag)
                <label class="mr-3">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}">
                    {{ $tag->name }}
                </label>
            @endforeach
        </div>

        {{-- image --}}
        <div class="form-group mb-3">
            <label>Thumbnail</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        {{-- content --}}
        <div class="form-group mb-4">
            <label>Isi Artikel</label>
            <textarea name="content" rows="8" class="form-control" required></textarea>
        </div>

        <button class="btn btn-primary" type="submit">Kirim Artikel</button>
    </form>

</div>
@endsection
