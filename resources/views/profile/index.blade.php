<?php

use Illuminate\Support\Facades\Auth;

$user = Auth::user();

?>

@extends('layouts.main')
@section('content')
<main>
    <div class="container">

        <div class="main_block">
            <h1>Профиль</h1>
            <h2>Управляйте аккаунтом</h2>

            <div class="profile_info__block">
                <div class="avatar">
                    {{ ucfirst(substr( Auth::user()->name, 0, 1 )) }}
                </div>
                <div class="info">
                    <span class="info_nickname">
                        {{ Auth::user()->name }}
                    </span>
                    <span class="info_email">
                        {{ Auth::user()->email }}
                    </span>
                </div>
            </div>

            <div class="statistic_block">

                <h3 class="title_statistic">Статистика</h3>

                <div class="statistic__blocks">

                    <div class="all_memories__block">
                        <div class="all_memories__icon">
                            <svg width="53" height="32" viewBox="0 0 53 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M36.2568 0.00683594C38.8989 0.140529 41 2.32472 41 5V13.1123L49.5 8.20605C50.7916 7.46036 52.3959 8.33966 52.4951 9.79492L52.5 9.9375V22.0625C52.4998 23.6019 50.8332 24.5637 49.5 23.7939L41 18.8867V27L40.9932 27.2568C40.8638 29.8138 38.8138 31.8638 36.2568 31.9932L36 32H5C2.23858 32 0 29.7614 0 27V5C0 2.23858 2.23858 6.44256e-08 5 0H36L36.2568 0.00683594ZM5 3C3.89543 3 3 3.89543 3 5V27C3 28.1046 3.89543 29 5 29H36C37.1046 29 38 28.1046 38 27V5C38 3.89543 37.1046 3 36 3H5ZM42 16L49.5 20.3301V11.6699L42 16Z" fill="#7C3BED" />
                            </svg>
                        </div>
                        <div class="all_count_memories">{{ $user->getMemories()->count() }}</div>
                        <span>Всего воспоминаний</span>
                    </div>

                    <div class="block_memories__block">
                        <div class="block_memories__icon">
                            <svg width="39" height="42" viewBox="0 0 39 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 0C25.5228 0 30 4.47715 30 10V17H35C37.2091 17 39 18.7909 39 21V38C39 40.2091 37.2091 42 35 42H4L3.79395 41.9951C1.68056 41.8879 0 40.14 0 38V21C2.57703e-07 18.7909 1.79086 17 4 17H9V11C9 4.92487 13.9249 5.15422e-07 20 0ZM4 20C3.44772 20 3 20.4477 3 21V38C3 38.5523 3.44772 39 4 39H35C35.5523 39 36 38.5523 36 38V21C36 20.4477 35.5523 20 35 20H4ZM20 3C15.5817 3 12 6.58172 12 11V17H27V10C27 6.13401 23.866 3 20 3Z" fill="#CAC9CA" />
                            </svg>
                        </div>
                        <div class="block_count_memories">{{ $user->getBlockedMemoriesCount() }}</div>
                        <span>Заблокировано</span>
                    </div>

                    <div class="accuses_memories__block">
                        <div class="accuses_memories__icon">
                            <svg width="39" height="47" viewBox="0 0 39 47" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.5264 1.34155C17.3093 -1.41987 23.4251 0.218783 26.1865 5.00171L31.1865 13.6619L28.5889 15.1619L23.5889 6.50171C21.6559 3.15369 17.3744 2.00627 14.0264 3.93921C10.2002 6.14824 8.88896 11.0407 11.0977 14.8669L14.835 21.3416H35C37.2091 21.3416 39 23.1324 39 25.3416V42.3416L38.9951 42.5476C38.8912 44.5926 37.2511 46.2329 35.2061 46.3367L35 46.3416H4L3.79395 46.3367C1.68069 46.2294 0.000211678 44.4814 0 42.3416V25.3416C3.54346e-07 23.1324 1.79086 21.3416 4 21.3416H11.3721L8.5 16.3669C5.46275 11.1058 7.26535 4.37908 12.5264 1.34155ZM4 24.3416C3.44772 24.3416 3 24.7893 3 25.3416V42.3416C3.00022 42.8937 3.44785 43.3416 4 43.3416H35C35.5521 43.3416 35.9998 42.8937 36 42.3416V25.3416C36 24.7893 35.5523 24.3416 35 24.3416H4Z" fill="#7C3BED" />
                            </svg>
                        </div>
                        <div class="accuses_count_memories">{{ $user->getUnblockedMemoriesCount() }}</div>
                        <span>Доступно</span>
                    </div>

                </div>

            </div>

            <div class="account_block">

                <h3 class="title_statistic">Аккаунт</h3>

                <div class="status_block">
                    Статус
                    <div class="status">Активный</div>
                </div>

                <form action="{{ route('logout') }}" method="get">
                    @csrf
                    <button id="logout" type="submit">Выйти из аккаунта</button>
                </form>

            </div>

        </div>

    </div>
</main>

@endsection
