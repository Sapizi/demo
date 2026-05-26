@extends('components.header')
@section('title', '{{$book->title}}')
@section('content')
    <h1>{{$book->title}}</h1>
    <i>Автор: {{$book->author}}</i>
    <i>Год: {{$book->year}}</i>
    <i>Жанр: {{$book->genre}}</i>
    <p>Описание: {{$book->description}}</p>
    <p>Количество: {{$book->quantity}}</p>
@endsection