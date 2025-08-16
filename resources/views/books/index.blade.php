@extends('layouts.app')
@section('title', 'Add new book')
@section('content')

<h1>@yield('title')</h1>

<form action="{{route('book.store')}}" method="post" enctype="multipart/form-data">
    @csrf
        <label class="form-label">Title</label>
        <input type="text" name="title" id="title" class="form-control rounded mb-3" autofocus>
        @error('title')
        <p class="text-danger small">{{$message}}</p>
        @enderror

        <div class="row">
            <div class="col-6 mb-3">
                <label class="form-label">Year Published</label>
                <input type="text" name="year_published" id="year_published" class="form-control rounded" placeholder="YYYY">
            </div>
            @error('year_published')
            <p class="text-danger small">{{$message}}</p>
            @enderror
            <div class="col-6 mb-3">
                <label class="form-label">Author</label>
                <select name="author_id" id="author" class="form-select">
                    <option value="">ANONYMOUS</option>
                    @foreach ( $all_authors as $author)
                    <option value="{{$author->id}}">{{$author->name}}</option>
                    @endforeach
                 </select>
                @error('author_id')
                <p class="text-danger small">{{$message}}</p>
                @enderror
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12 text-start">
                <label for="photo" class="form-label">Cover Photo (optional)</label>
            </div>
            <div class="col-6">
                <input type="file" name="photo" id="photo" class="form-control">
            </div>
            <div class="col-6">
                <button type="submit" class="btn btn-success w-100">
            <i class="fa-solid fa-plus"></i>Add
            </button>
            </div>
            <div class="col-12 text-start form-text" id="image-info">
                Acceptable formats are jpeg, jpg, png, gif only<br>Max file size is 1048KB.
            </div>
            @error('photo')
                <p class="text-danger small">{{$message}}</p>
            @enderror
        </div>
</form>

@forelse ($all_books as $book)
    <div class="border border-2 rounded d-flex align-items-center ps-3">
        <p class="h5"><a href="{{route('book.show', $book->id)}}" >{{$book->title}}</a></p>

        <div class="col d-flex justify-content-end">
                <a href="{{route('book.edit', $book->id)}}" class="btn text-warning"><i class="fa-solid fa-file-pen "></i></a>
                <a href="{{route('book.delete', $book->id)}}" class="btn text-danger"><i class="fa-solid fa-trash-can"></i></a>
        </div>
    </div>
    
@empty
    <div class="text-center" style="margin-top: 100px;">
            <h2 class="text-secondary">No books yet</h2>
        </div>
@endforelse

@endsection