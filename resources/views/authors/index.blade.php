@extends('layouts.app')
@section('title', 'Authors')
@section('content')

<h1>@yield('title')</h1>

<form action="{{route('author.store')}}" method="post" class=" mb-5">
    @csrf
    <div class="input-group">
        <input type="text" name="name" id="name" class="form-control rounded" placeholder="Add new author" autofocus>
        <button type="submit" class="btn btn-success rounded ms-3">
        <i class="fa-solid fa-plus"></i>Add
        </button>        
    </div> 
        @error('name')
            <p class="text-danger small d-block">{{$message}}</p>
        @enderror
</form>
    
@forelse ($all_authors as $author )
    <div class="border border-2 rounded p-2 d-flex justify-content-between align-items-center">
            <p class="h4">{{ $author->name }}</p>
            <div class="col d-flex justify-content-end">
                <a href="{{route('author.edit', $author->id)}}" class="btn text-warning"><i class="fa-solid fa-file-pen "></i></a>
                <a href="{{route('author.delete',$author->id)}}" class="btn text-danger"><i class="fa-solid fa-trash-can"></i></a>
            </div>
    </div>
@empty
    <div class="text-center mt-3">
        <h2 class="text-secondary">No authors yet</h2>
    </div>
@endforelse



@endsection