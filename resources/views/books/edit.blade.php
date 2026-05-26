@extends('components.header')
@section('title', 'Главная')
@section('content')
    <h1>Редактирование книги</h1>
    <form action="{{route('books.index')}}" >
        @csrf
        <button type="submit" class="btn btn-primary">Назад</button>
    </form>
    <form method="post" action='{{route("books.update", $book)}}'>
        @csrf
        @method('put')
        <div class="mb-3">
            <label for="title" class="form-label">Название</label>
            <input type="text" value={{$book->title}} class="form-control @error('title') is-invalid @enderror" id="title" name="title">
            <div class="invalid-feedback">
                @error('name')
                    {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="author" class="form-label">Автор</label>
            <input type="text" value={{$book->author}} class="form-control @error('author') is-invalid @enderror" id="author" name="author">
            <div class="invalid-feedback">
                @error('author')
                    {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="year" class="form-label">Год</label>
            <input type="text" value={{$book->year}} class="form-control @error('year') is-invalid @enderror" id="year" name="year">
            <div class="invalid-feedback">
                @error('year')
                    {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="genre" class="form-label">Жанр</label>
            <input type="text" value={{$book->genre}} class="form-control @error('genre') is-invalid @enderror" id="genre" name="genre">
            <div class="invalid-feedback">
                @error('genre')
                    {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Описание</label>
            <input type="text" value={{$book->description}} class="form-control @error('description') is-invalid @enderror" id="description" name="description">
            <div class="invalid-feedback">
                @error('description')
                    {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="quantity"  class="form-label">Количество</label>
            <input type="text"value={{$book->quantity}} class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity">
            <div class="invalid-feedback">
                @error('quantity')
                    {{$message}}
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Создать</button>
    </form>
@endsection