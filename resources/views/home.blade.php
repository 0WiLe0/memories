
@extends('layouts.main')
@section('content')
    <main>
        <div class="container">

            <div class="main_block">
                <h1>Мои воспоминания</h1>
                <h2>Управляйте своими видео-посланиями из прошлого</h2>


                <div class="all_memories__block">
                    <div class="swap_type_records">
                        <div class="all_records active_records_swap" data-filter="all">Все</div>
                        <div class="block_records" data-filter="locked">Заблокированные</div>
                        <div class="free_records" data-filter="free">Доступные</div>
                    </div>

                    <div class="cards">

                        @if( !$memories->isEmpty()  )
                            @foreach($memories as $memory)

                                <article class="{{ $memory->date_unlock > date('Y-m-d H:i:s') ? 'memory-card memory-card--locked' : 'memory-card' }}"
                                         data-video="{{ asset('storage/'.$memory->memory_url) }}"
                                         data-locked="{{ $memory->date_unlock > date('Y-m-d H:i:s') ? 1 : 0 }}"
                                ">
                                <div class="memory-card__media">
                                    <img class=" {{ $memory->date_unlock > date('Y-m-d H:i:s') ? 'memory-card--locked memory-card__image' : 'memory-card__image'  }} "
                                         src=""
                                         alt="Видеосообщение">

                                    @if($memory->date_unlock < date('Y-m-d H:i:s'))
                                        <div class="status-badge status-badge--available">Доступно</div>
                                    @else
                                        <div class="status-badge status-badge--locked">Заблокировано</div>
                                    @endif

                                    @if($memory->date_unlock > date('Y-m-d H:i:s'))
                                        <div class="lock-overlay">
                                            <div class="lock-icon"><span>
                                            <svg width="39" height="42" viewBox="0 0 39 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                                              <path d="M20 0C25.5228 0 30 4.47715 30 10V17H35C37.2091 17 39 18.7909 39 21V38C39 40.2091 37.2091 42 35 42H4L3.79395 41.9951C1.68056 41.8879 0 40.14 0 38V21C2.57703e-07 18.7909 1.79086 17 4 17H9V11C9 4.92487 13.9249 5.15422e-07 20 0ZM4 20C3.44772 20 3 20.4477 3 21V38C3 38.5523 3.44772 39 4 39H35C35.5523 39 36 38.5523 36 38V21C36 20.4477 35.5523 20 35 20H4ZM20 3C15.5817 3 12 6.58172 12 11V17H27V10C27 6.13401 23.866 3 20 3Z" fill="#CAC9CA" />
                                            </svg>
                                        </span></div>
                                            <div class="lock-text">Заблокировано</div>
                                        </div>
                                    @endif


                                    <div class="duration">
                                <span class="duration-icon">
                                    <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <path d="M8.28711 0C12.8642 0 16.5752 3.84161 16.5752 8.58008L16.5645 9.02148C16.3424 13.5547 12.7211 17.1592 8.28711 17.1592C3.85333 17.1589 0.232806 13.5545 0.0107422 9.02148L0 8.58008C0 3.84176 3.71023 0.000239038 8.28711 0ZM8.28711 1C4.29489 1.00024 1 4.3611 1 8.58008C1.00017 12.7989 4.29499 16.1589 8.28711 16.1592C12.2794 16.1592 15.575 12.7991 15.5752 8.58008C15.5752 4.36095 12.2795 1 8.28711 1ZM9.04297 9.09473L11.9365 10.8242L11.4492 11.6973L7.53418 9.35742L8.02148 8.48438L8.04297 8.49707V4.67969H9.04297V9.09473Z" fill="white" />
                                    </svg>
                                </span>
                                        <span></span>
                                    </div>
                                </div>
                                <div class="memory-card__body">
                                    <div class="memory-title">{{ $memory->title }}</div>
                                    <div class="memory-meta">
                                        <div class="memory-meta__left">
                                    <span class="meta-icon">
                                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                              <path d="M6.02734 1.5625H12.5625V0H13.5625V1.5625H17.082L17.1846 1.56738C17.6886 1.61877 18.082 2.04487 18.082 2.5625V17.7217L18.0771 17.8242C18.0294 18.2947 17.655 18.6688 17.1846 18.7168L17.082 18.7217H1L0.897461 18.7168C0.393347 18.6655 0 18.2393 0 17.7217V2.5625C8.31325e-07 2.04482 0.393332 1.61871 0.897461 1.56738L1 1.5625H5.02734V0H6.02734V1.5625ZM1 17.7217H17.082V7.80273H1V17.7217ZM1 6.80273H17.082V2.5625H13.5625V4.67969H12.5625V2.5625H6.02734V4.67969H5.02734V2.5625H1V6.80273Z" fill="#8C8C8C" />
                                            </svg>
                                    </span>
                                            @if($memory->date_unlock > date('Y-m-d H:i:s'))
                                                <span>Разблокируется {{ $memory->date_unlock }}</span>
                                            @else
                                                <span>Открыто
                                                    {{ $daysPassed = floor( (time() - strtotime($memory->date_unlock)) / 86400) }}
                                                    дней назад</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                </article>

                            @endforeach
                        @else
                            <div class="cards--mome">
                                Воспоминаний нет
                            </div>
                        @endif

                    </div>
                </div>


            </div>

        </div>
    </main>

    <div class="modal" id="memoryModal" aria-hidden="true">
        <div class="modal__overlay" data-close></div>

        <div class="modal__content" role="dialog" aria-modal="true" aria-label="Просмотр видео">
            <button class="modal__close" type="button" data-close>×</button>

            <video id="memoryModalVideo" controls playsinline style="width:100%; height: 730px;"></video>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const filterButtons = document.querySelectorAll('.swap_type_records > div');
            const cards = document.querySelectorAll('.memory-card');

            filterButtons.forEach(btn => {
                btn.addEventListener('click', () => {

                    // активная кнопка
                    filterButtons.forEach(b => b.classList.remove('active_records_swap'));
                    btn.classList.add('active_records_swap');

                    const filter = btn.dataset.filter;

                    cards.forEach(card => {
                        const locked = card.dataset.locked === '1';

                        // Все
                        if (filter === 'all') {
                            card.style.display = '';
                            return;
                        }

                        // Заблокированные
                        if (filter === 'locked') {
                            card.style.display = locked ? '' : 'none';
                            return;
                        }

                        // Доступные
                        if (filter === 'free') {
                            card.style.display = !locked ? '' : 'none';
                        }
                    });

                });
            });

        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('memoryModal');
            const video = document.getElementById('memoryModalVideo');

            function openModal(src) {
                video.src = src;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                // необязательно, но приятно
                video.currentTime = 0;
                video.play?.().catch(() => {});
                document.body.style.overflow = 'hidden';
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                video.pause?.();
                video.removeAttribute('src');
                video.load();
                document.body.style.overflow = '';
            }

            // клик по карточкам
            document.addEventListener('click', (e) => {
                const card = e.target.closest('.memory-card');
                if (!card) return;

                const locked = card.dataset.locked === '1';
                if (locked) {
                    // можешь заменить на свой toast/alert
                    // alert('Этот контент заблокирован до даты разблокировки');
                    return;
                }

                const src = card.dataset.video;
                if (!src) return;

                openModal(src);
            });

            // закрытие по overlay/крестику
            modal.addEventListener('click', (e) => {
                if (e.target.matches('[data-close]')) closeModal();
            });

            // закрытие по Esc
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
            });
        });
    </script>

    <script>

        (async () => {
            const cards = document.querySelectorAll(".memory-card[data-video]");
            if (!cards.length) return;

            const formatDuration = (sec) => {
                if (!isFinite(sec)) return "";
                sec = Math.max(0, Math.floor(sec));
                const m = Math.floor(sec / 60);
                const s = sec % 60;
                return `${m}:${String(s).padStart(2, "0")}`;
            };

            const makeThumbnail = (url, seekTo = 1.0) =>
                new Promise((resolve, reject) => {
                    const v = document.createElement("video");
                    v.preload = "metadata";
                    v.muted = true;
                    v.playsInline = true;
                    v.crossOrigin = "anonymous"; // поможет только если сервер отдаёт CORS (на своём домене обычно ок)
                    v.src = url;

                    v.onloadedmetadata = () => {
                        // если видео короче 1 секунды — берём почти начало
                        const t = Math.min(Math.max(0.1, seekTo), Math.max(0.1, v.duration - 0.1));
                        v.currentTime = t;
                    };

                    v.onseeked = () => {
                        try {
                            const canvas = document.createElement("canvas");
                            canvas.width = v.videoWidth || 640;
                            canvas.height = v.videoHeight || 360;

                            const ctx = canvas.getContext("2d");
                            ctx.drawImage(v, 0, 0, canvas.width, canvas.height);

                            const dataUrl = canvas.toDataURL("image/jpeg", 0.85);
                            resolve({ dataUrl, duration: v.duration });

                            // чистим
                            v.src = "";
                        } catch (e) {
                            reject(e);
                        }
                    };

                    v.onerror = () => reject(new Error("Не удалось загрузить видео для превью"));
                });

            for (const card of cards) {
                const url = card.dataset.video;
                const img = card.querySelector(".memory-card__image");
                const durationText = card.querySelector(".duration span:last-child");

                if (!url) continue;

                // 1) Сначала просто длительность (быстро)
                // Можно сделать легче: отдельным video preload=metadata без кадра,
                // но тут мы всё равно делаем кадр — он отдаст и duration.

                try {
                    const { dataUrl, duration } = await makeThumbnail(url, 1.0);

                    if (durationText) durationText.textContent = formatDuration(duration);
                    if (img && dataUrl) img.src = dataUrl;
                } catch (e) {
                    // Если кадр не смогли снять (например, CORS) —
                    // хотя бы попробуем получить только duration через metadata
                    try {
                        const d = await new Promise((resolve, reject) => {
                            const v = document.createElement("video");
                            v.preload = "metadata";
                            v.src = url;
                            v.onloadedmetadata = () => resolve(v.duration);
                            v.onerror = reject;
                        });
                        if (durationText) durationText.textContent = formatDuration(d);
                    } catch {
                        // оставим как есть (плейсхолдер картинка + пустая длительность)
                    }
                }
            }
        })();
    </script>
@endsection

