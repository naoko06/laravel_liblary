@extends('layouts.app')
@section('title', 'Edit author')
@section('content')

<h1>@yield('title')</h1>
<form action="{{route('author.update', $author->id)}}" method="post">
    @csrf
    @method('PATCH')
    <input type="text" name="name" value="{{$author->name}}" class="form-control mb-5" autofocus>
    <div class="d-flex gap-4">
    <a href="{{route('author.show')}}" class="btn btn-outline-warning w-50">Cancel</a>
    <button type="submit" class="btn btn-warning w-50">Update</button>
    </div>
</form>
@endsection