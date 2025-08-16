@extends('layouts.app')
@section('title', 'Edit book')
@section('content')

<h1>@yield('title')</h1>

<form action="{{route('book.update', $book->id)}}" method="post" enctype="multipart/form-data" class="d-flex gap-4">
    @csrf
    @method('PATCH')
        <div class="col-3">
            @if($book->cover_photo)
                <img src="{{ asset('storage/images/' . $book->cover_photo)}}" alt="{{$book->cover_image}}" class="w-100 img-thumbnail">
                @else
                <i class="fa-solid fa-image fa-10x d-block text-center"></i>
                @endif
        </div>
        <div class="col-9">
            <label class="form-label">Title</label>
        <input type="text" name="title" id="title" value="{{old('title', $book->title)}}" class="form-control rounded mb-3" autofocus>
        @error('title')
            <p class="text-danger small">{{ $message }}</p>
        @enderror

        <div class="row">
            <div class="col-6 mb-3">
                <label class="form-label">Year Published</label>
                <input type="text" name="year_published" id="year_published" value="{{old('year_published', $book->year_published)}}" class="form-control rounded" placeholder="YYYY">
                @error('year_published')
                <p class="text-danger small">{{ $message }}</p>
                @enderror
            </div>
            <div class="col-6 mb-3">
                <label class="form-label">Author</label>
                <select name="author_id" id="author" class="form-select">
                    <option value="">ANONYMOUS</option>
                    @foreach ( $all_authors as $author)
                    @if ($author->id == $book->author_id)
                        <option value="{{$author->id}}" selected>{{$author->name}}</option>
                    @else
                        <option value="{{$author->id}}">{{$author->name}}</option>
                    @endif
                    @endforeach
                    </select>
                    @error('author_id')
                    <p class="text-danger small">{{$message}}</p>
                    @enderror
            </div>
        </div>
            <div class="col-12 mb-3">
                <label for="photo" class="form-label">Cover Photo (optional)</label>
                <input type="file" name="photo" id="photo" class="form-control" aria-describedby="image-info">
                <div class="form-text" id="image-info">
                Acceptable formats are jpeg, jpg, png, gif only<br>Max file size is 1048KB.
                </div>
                @error('photo')
                <p class="text-danger small">{{ $message }}</p>
                @enderror
            </div>
            <div class="col-12 text-center my-auto d-flex gap-4">
                <a href="{{route('book.index')}}" class="btn btn-outline-warning w-100">Cancel</a>
                <button type="submit" class="btn btn-warning w-100">
                <i class="fa-solid fa-check"></i>Update
                </button>
            </div>
       
        </div>     
</form>

@endsection