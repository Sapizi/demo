@extends('components.header')
@section('title', 'Главная')
@section('content')
    <h1>Главная</h1>
    <form action="{{route('books.create')}}" >
        @csrf
        <button type="submit" class="btn btn-primary">Добавить</button>
    </form>
    <table class="table">
        <thead>
            <tr>
            <th scope="col">Название</th>
            <th scope="col">Автор</th>
            <th scope="col">Год</th>
            <th scope="col">Жанр</th>
            <th scope="col">Описание</th>
            <th scope="col">Количество</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <th scope="row">{{$book -> author }}</th>
                <td>{{$book -> title }}</td>
                <td>{{$book -> year }}</td>
                <td>{{$book -> genre }}</td>
                <td>{{$book -> description }}</td>
                <td>{{$book -> quantity }}</td>
                <td>
                    <a href="{{route('books.show', $book)}} " class='btn btn-info btn-sm'>Посмотреть</a>
                </td>
                <td>
                    <a href="{{route('books.edit', $book)}} " class='btn btn-warning'>Редактировать</a>
                </td>
                <td>
                    <form action="{{route('books.destroy', $book)}}" method='post'>

                        @csrf
                        @method("DELETE")
                        <button type="submit" class="btn btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection