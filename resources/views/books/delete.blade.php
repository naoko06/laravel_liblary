@extends('layouts.app')
@section('title', 'Delete book')
@section('content')

<h1>@yield('title')</h1>
<form action="{{route('book.destroy', $book->id)}}" method="post">
    @csrf
    @method('DELETE')
    <p>Are you sure you want to delete <span class="fw-bold">{{$book->title}} by {{$book->author->name}}</span>?</p>
    <div class="d-flex gap-4">
    <a href="{{route('book.index')}}" class="btn btn-outline-danger w-50">Cancel</a>
    <button type="submit" class="btn btn-danger w-50"><i class="fa-solid fa-triangle-exclamation"></i>Delete</button>
    </div>
</form>
@endsection