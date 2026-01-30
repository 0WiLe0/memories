@extends('layouts.auth')
@section('content')
    <h1>MEMORIES</h1>

    <ul>
        @foreach( $errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>

    <form id="register" action="{{ route('register') }}" method="post">
        @csrf
        <div class="form_block">
            <h3>Добро пожаловать в Memories</h3>
            <p>Зарегистрируйтесь, чтобы начать создавать воспоминания для себя из будущего</p>

            <label for="name">Nickname</label>
            <input id="name" name="name" placeholder="Введите Name" value="{{ old('name') }}" type="text">
            <label for="email">Email</label>
            <input id="email" name="email" placeholder="Введите Email" value="{{ old('email') }}" type="text">
            <label for="password">Введите Пароль</label>
            <input id="password" name="password" placeholder="Пароль"  type="password">
            <label for="password_confirmation">Повторите Пароль</label>
            <input id="password_confirmation" name="password_confirmation" placeholder="Повторите Пароль" type="password">

            <button type="submit">Зарегистрироваться</button>

            <span>или <a href="{{ route('login') }}">войти</a></span>
        </div>
    </form>
@endsection
