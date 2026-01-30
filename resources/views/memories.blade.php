
@extends('layouts.main')
@section('content')
    <main>
        <div class="container">

            <div class="main_block">
                <h1>Мои воспоминания</h1>
                <h2>Управляйте своими видео-посланиями из прошлого</h2>

                <div class="record_memories__block">

                    <div class="record_block">
                        <h3 class="title_record__block">Запись воспоминания</h3>

                        <div class="camera_block">
                            <div class="background_camera">
                                <video id="video" autoplay></video>
                            </div>
                        </div>

                        <div class="button_camera__block">

                            <button class="start_record">
                                <svg width="22" height="15" viewBox="0 0 22 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13 0C14.6569 0 16 1.34315 16 3V5.76758L19.75 3.60254C20.375 3.24185 21.1462 3.64244 21.2402 4.32812L21.25 4.46875V10.5312C21.2499 11.3009 20.4166 11.7822 19.75 11.3975L16 9.23145V12C16 13.6569 14.6569 15 13 15H3L2.8457 14.9961C1.31166 14.9184 0.0816253 13.6883 0.00390625 12.1543L0 12V3C0 1.34315 1.34315 0 3 0H13ZM3 2C2.44772 2 2 2.44772 2 3V12C2 12.5523 2.44772 13 3 13H13C13.5523 13 14 12.5523 14 12V3C14 2.44772 13.5523 2 13 2H3ZM17 7.5L19.25 8.79883V6.20117L17 7.5Z" fill="white" />
                                </svg>
                                Начать запись
                            </button>

                            <button class="upload_record">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 13C21.1046 13 22 13.8954 22 15V20C22 21.1045 21.1045 22 20 22H2C0.895456 22 4.12314e-05 21.1045 0 20V15C0 13.8954 0.895431 13 2 13V20H20V13ZM10.293 0.292969C10.6835 -0.0975552 11.3165 -0.0975552 11.707 0.292969L18.0713 6.65723C18.4615 7.04778 18.4617 7.68088 18.0713 8.07129C17.6809 8.46166 17.0478 8.46147 16.6572 8.07129L12 3.41406V16H10V3.41406L5.34277 8.07129C4.95223 8.46147 4.31913 8.46166 3.92871 8.07129C3.5383 7.68088 3.53852 7.04778 3.92871 6.65723L10.293 0.292969Z" fill="white" />
                                </svg>
                                Загрузить видео
                            </button>

                        </div>

                    </div>

                    <div class="info_block">

                        <h3 class="title_record__block">Запись воспоминания</h3>


                        <form id="info_form" action="{{ route('memories') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="name_record__block">
                                <label for="title">Название</label>
                                <input id="name_record" name="title" placeholder="Введите название" type="text">
                                <span class="count_letter">0/60</span>
                                @error('title')
                                    {{ $message }}
                                @enderror
                            </div>

                            <div class="date-input-block">
                                <label for="date_unlock">Выберите дату</label>

                                <div class="date-input-wrapper">
                                    <input id="date_unlock" name="date_unlock" type="date">
                                </div>

                                <div>
                                    @error('date_unlock')
                                        {{ $message }}
                                    @enderror
                                </div>

                                <span class="note">Минимальный срок блокировки - 6 месяцев</span>

                                @error('message')
                                    {{ $message }}
                                @enderror
                            </div>


                            <button class="send_record" type="submit">Сохранить воспоминание</button>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </main>


    <script>
        // resources/js/memory-recorder.js
        (() => {
            // ====== CONFIG ======
            // Кнопки/элементы у тебя уже есть в шаблоне (video + .start_record + .upload_record)
            const videoEl = document.getElementById("video");
            const startBtn = document.querySelector(".start_record");
            const uploadBtn = document.querySelector(".upload_record");
            const formEl = document.getElementById("info_form");

            if (!videoEl || !startBtn || !uploadBtn || !formEl) return;

            // Создадим селект микрофона и селект камеры прямо из JS (чтобы HTML не трогать)
            const controlsWrap = document.createElement("div");
            controlsWrap.style.display = "grid";
            controlsWrap.style.gap = "8px";
            controlsWrap.style.marginTop = "10px";

            const micSelect = document.createElement("select");
            micSelect.className = "mic_select";
            const camSelect = document.createElement("select");
            camSelect.className = "cam_select";

            micSelect.innerHTML = `<option value="">Микрофон: авто</option>`;
            camSelect.innerHTML = `<option value="">Камера: авто</option>`;

            // Вставим селекты под видео (внутрь camera_block/record_block — куда найдём)
            const cameraBlock = videoEl.closest(".record_block") || videoEl.parentElement;
            cameraBlock.appendChild(controlsWrap);
            controlsWrap.appendChild(camSelect);
            controlsWrap.appendChild(micSelect);

            // Скрытый input для файла (видео), чтобы сабмитить через form multipart/form-data
            const fileInput = document.createElement("input");
            fileInput.type = "file";
            fileInput.name = "video";
            fileInput.accept = "video/webm,video/mp4,video/*";
            fileInput.hidden = true;
            formEl.appendChild(fileInput);

            // ====== STATE ======
            let stream = null;
            let recorder = null;
            let chunks = [];
            let recordedBlob = null;

            // ====== HELPERS ======
            const stopStream = () => {
                if (!stream) return;
                stream.getTracks().forEach((t) => t.stop());
                stream = null;
            };

            const setPreview = (s) => {
                videoEl.srcObject = s;
                videoEl.muted = true; // чтобы не было эха при записи
                videoEl.playsInline = true;
                videoEl.autoplay = true;
            };

            // Подбор mimeType для MediaRecorder
            const pickMimeType = () => {
                const candidates = [
                    "video/webm;codecs=vp9,opus",
                    "video/webm;codecs=vp8,opus",
                    "video/webm",
                    "video/mp4", // может не поддерживаться в MediaRecorder у большинства браузеров
                ];
                for (const t of candidates) {
                    if (window.MediaRecorder && MediaRecorder.isTypeSupported(t)) return t;
                }
                return "";
            };

            const blobToFile = (blob, filename) => {
                try {
                    return new File([blob], filename, { type: blob.type });
                } catch {
                    // старые браузеры
                    blob.name = filename;
                    return blob;
                }
            };

            const updateStartButton = (isRecording) => {
                if (isRecording) {
                    startBtn.dataset.recording = "1";
                    startBtn.innerText = "Остановить запись";
                } else {
                    startBtn.dataset.recording = "0";
                    startBtn.innerText = "Начать запись";
                }
            };

            // ====== DEVICES ======
            const loadDevices = async () => {
                // Важно: label устройств появятся только после того, как пользователь дал разрешение
                const devices = await navigator.mediaDevices.enumerateDevices();

                const mics = devices.filter((d) => d.kind === "audioinput");
                const cams = devices.filter((d) => d.kind === "videoinput");

                // пересобираем options
                camSelect.innerHTML = `<option value="">Камера: авто</option>`;
                cams.forEach((d, idx) => {
                    const opt = document.createElement("option");
                    opt.value = d.deviceId;
                    opt.textContent = d.label || `Камера ${idx + 1}`;
                    camSelect.appendChild(opt);
                });

                micSelect.innerHTML = `<option value="">Микрофон: авто</option>`;
                mics.forEach((d, idx) => {
                    const opt = document.createElement("option");
                    opt.value = d.deviceId;
                    opt.textContent = d.label || `Микрофон ${idx + 1}`;
                    micSelect.appendChild(opt);
                });
            };

            // ====== STREAM START ======
            const startPreview = async () => {
                stopStream();

                const audioDeviceId = micSelect.value || undefined;
                const videoDeviceId = camSelect.value || undefined;

                const constraints = {
                    video: videoDeviceId
                        ? { deviceId: { exact: videoDeviceId } }
                        : { width: { ideal: 1280 }, height: { ideal: 720 } },
                    audio: audioDeviceId ? { deviceId: { exact: audioDeviceId } } : true,
                };

                stream = await navigator.mediaDevices.getUserMedia(constraints);
                setPreview(stream);
            };

            // ====== RECORDING ======
            const startRecording = () => {
                if (!stream) throw new Error("Нет активного потока камеры/микрофона");

                chunks = [];
                recordedBlob = null;

                const mimeType = pickMimeType();
                const options = mimeType ? { mimeType } : undefined;

                recorder = new MediaRecorder(stream, options);

                recorder.ondataavailable = (e) => {
                    if (e.data && e.data.size > 0) chunks.push(e.data);
                };

                recorder.onstop = () => {
                    recordedBlob = new Blob(chunks, { type: recorder.mimeType || "video/webm" });

                    // положим записанное видео в input[name="video"], чтобы Laravel принял как файл
                    const ext = recordedBlob.type.includes("mp4") ? "mp4" : "webm";
                    const file = blobToFile(recordedBlob, `memory-${Date.now()}.${ext}`);
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    fileInput.files = dt.files;

                    // можно сразу показать playback вместо live preview:
                    // videoEl.srcObject = null;
                    // videoEl.src = URL.createObjectURL(recordedBlob);
                    // videoEl.controls = true;
                    // videoEl.play();
                };

                recorder.start(250); // каждые 250мс отдаёт куски
                updateStartButton(true);
            };

            const stopRecording = () => {
                if (recorder && recorder.state !== "inactive") {
                    recorder.stop();
                }
                updateStartButton(false);
            };

            // ====== EVENTS ======
            // 1) При первом клике на "Начать запись" — запросим доступ, заполним устройства, запустим превью и запись
            startBtn.addEventListener("click", async (e) => {
                e.preventDefault();

                const isRecording = startBtn.dataset.recording === "1";

                try {
                    if (!isRecording) {
                        // если превью ещё не стартовало — стартуем
                        if (!stream) {
                            await startPreview();
                            await loadDevices();
                        }
                        startRecording();
                    } else {
                        stopRecording();
                    }
                } catch (err) {
                    console.error(err);
                    alert("Не удалось запустить камеру/микрофон. Проверь разрешения браузера.");
                    updateStartButton(false);
                }
            });

            // 2) Смена микрофона/камеры: перезапускаем превью (если идёт запись — остановим)
            const restartOnChange = async () => {
                const wasRecording = startBtn.dataset.recording === "1";
                if (wasRecording) stopRecording();
                try {
                    await startPreview();
                } catch (err) {
                    console.error(err);
                    alert("Не удалось переключить устройство. Проверь разрешения.");
                }
            };

            micSelect.addEventListener("change", restartOnChange);
            camSelect.addEventListener("change", restartOnChange);

            // 3) "Загрузить видео" — выбираем файл и кладём его в input[name="video"]
            uploadBtn.addEventListener("click", (e) => {
                e.preventDefault();
                fileInput.click();
            });

            fileInput.addEventListener("change", () => {
                // если пользователь выбрал файл — можно (опционально) показать его в плеере
                if (fileInput.files && fileInput.files[0]) {
                    stopStream();
                    const url = URL.createObjectURL(fileInput.files[0]);
                    videoEl.srcObject = null;
                    videoEl.src = url;
                    videoEl.controls = true;
                    videoEl.muted = false;
                    updateStartButton(false);
                }
            });

            // 4) На сабмит формы — убедимся что есть видео
            formEl.addEventListener("submit", (e) => {
                // если видео нет — не даём отправить
                if (!fileInput.files || fileInput.files.length === 0) {
                    e.preventDefault();
                    alert("Сначала запишите видео или загрузите файл.");
                }
            });

            // 5) Если вкладка скрылась — остановим запись/стрим
            document.addEventListener("visibilitychange", () => {
                if (document.hidden) {
                    try {
                        stopRecording();
                    } catch {}
                    stopStream();
                }
            });
        })();

    </script>
@endsection

