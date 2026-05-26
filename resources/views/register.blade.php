@extends('components.header')
@section('title', 'Регистрация')
@section('content')
    <form method='post' action='{{route("registerPost")}}'>
        @csrf
        <div class="mb-3">
            <label for="login" class="form-label">Логин</label>
            <input type="text" class="form-control @error('login') is-invalid @enderror" name="login" id="login">
            <div class="">
                @error('login')
                    {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">ФИО</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name">
            <div class="">
                @error('name')
                    {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password">
            <div class="">
                @error('password')
                    {{$message}}
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
    </form>
@endsection