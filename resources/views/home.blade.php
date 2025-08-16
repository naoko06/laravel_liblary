@extends('layouts.app')
@section('title', 'Home')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <a href="{{route('author.show')}}" class="text-decoration-none"><h1 class="text-primary fw-bold">Authors {{$count}}</h1></a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <a href="{{route('book.index')}}" class="text-decoration-none">
                        <h1 class="text-success fw-bold">Books {{$book_count}}</h1>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
