<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MEMORIES</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans+Narrow:wght@400;700&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Slabo+13px&display=swap" rel="stylesheet">

    @if( request()->is('home') || request()->is('memories') )
        <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    @endif
</head>
<body>


    <header>
        <div class="container">
           <div class="header_block">

               <a href="{{ route('home') }}" class="logo">
                   MEMORIES
               </a>

               <nav>
                   <ul class="menu">
                       <li>
                           <a href="{{ route('home') }}" class="memories-menu">Все воспоминания</a>
                       </li>
                       <li>
                           <a href="{{ route('memories') }}" class="record-menu">Записать воспоминания</a>
                       </li>
                   </ul>
               </nav>

               <div class="right_block">
                   <a href="{{ route('profile.index') }}" class="profile">
                       <div class="avatar">{{ ucfirst(substr(Auth::user()->name, 0, 1)) }}</div>
                       <div class="nickname">{{ Auth::user()->name }}</div>
                   </a>
               </div>

           </div>
        </div>
    </header>

    @yield('content')

    <footer>
        © 2025 MEMORIES
    </footer>

    <script src="{{asset('js/main.js')}}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {

            // ---------- МОДАЛКА ----------
            const modal = document.getElementById("videoModal");
            const modalClose = document.getElementById("modalClose");
            const modalWrapper = document.getElementById("modalVideoWrapper");

            const cards = document.querySelectorAll(".memory-card");

            cards.forEach(card => {
                card.addEventListener("click", () => {
                    modal.classList.add("active");

                    const isLocked = card.classList.contains("memory-card--locked");

                    // Очищаем содержимое модалки
                    modalWrapper.innerHTML = "";

                    if (!isLocked) {
                        // ВИДЕО ДОСТУПНО — показываем плеер
                        modalWrapper.innerHTML = `
                    <video controls autoplay>
                        <source src="https://www.html5rocks.com/en/tutorials/video/basics/devstories.webm" type="video/webm">
                        Ваш браузер не поддерживает видео.
                    </video>
                `;
                    } else {
                        // ВИДЕО ЗАБЛОКИРОВАНО — не пускаем
                        modalWrapper.innerHTML = `
                    <div class="modal__locked-text">
                        Это воспоминание пока заблокировано

                    </div>
                `;
                    }
                });
            });

            // закрытие модалки
            modalClose.addEventListener("click", () => {
                modal.classList.remove("active");
                modalWrapper.innerHTML = "";
            });

            modal.addEventListener("click", (e) => {
                if (e.target === modal) {
                    modal.classList.remove("active");
                    modalWrapper.innerHTML = "";
                }
            });

        });
    </script>


</body>
</html>
