@extends('layouts.app')
@section('title', 'Book Preview')
@section('content')



<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h1>@yield('title')</h1>
        <div class="button-group">
            <a href="{{route('book.index')}}" class="btn btn-warning text-left">Back</a>
        <a href="{{route('book.edit', $book->id)}}" class="btn btn-warning text-left">Edit this book</a>
        </div>
    </div>  
    <div class="card-body d-flex gap-4">
        <div class="col-3">
            @if ($book->cover_photo)
                <img src="{{asset('/storage/images/'. $book->cover_photo)}}" alt="" class="img-thumbnail w-100">
            @else
                <i class="fa-solid fa-image fa-10x d-block text-center"></i>
            @endif
        </div>
        <div class="col-9">
            <h3>{{$book->title}}</h3>
            <p>by {{$book->author->name ?? 'Anonymous'}}</p>
            <p class="mt-3">published in {{$book->year_published}}</p>
        </div>
    </div>
</div>

@endsection