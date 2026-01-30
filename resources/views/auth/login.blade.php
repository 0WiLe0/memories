@extends('layouts.auth')
@section('content')
    <h1>MEMORIES</h1>

    <ul>
        @foreach( $errors as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>

    <form id="login" action="{{ route('login') }}" method="post">
        @csrf
        <div class="form_block">
            <h3>Добро пожаловать в Memories</h3>
            <p>Зарегистрируйтесь, чтобы начать создавать воспоминания для себя из будущего</p>

            <label for="email">Email</label>
            <input id="email" name="email" placeholder="Введите Email" type="email">
            <label for="password">Введите Пароль</label>
            <input id="password" name="password" placeholder="Пароль" type="password">

            <button type="submit">Войти</button>

            <span>или <a href="{{ route('register') }}">Зарегистрироваться</a></span>
        </div>
    </form>
@endsection
