<!DOCTYPE html>
<html lang="ru">
<head>
    @include('layouts.meta')

    <link href="{{ asset('css/app.css') }}" rel="stylesheet" preload>

    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="GDT" />
    <link rel="manifest" href="/site.webmanifest" />
    <meta name="yandex-verification" content="82fe499071356093" />

    <meta name="ahrefs-site-verification" content="05f839dd5dff17b1a355b20b964d8f8e57134ebec25675019dd8a2411063b969">

    <!-- Google Fonts с оптимизацией -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

    <!-- HLS.js: инициализация видео сразу после загрузки библиотеки -->
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest" onload="initVideoPlayer()"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js" defer></script>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Предзагрузка критичных ресурсов -->
    <link rel="preload" href="https://cdn.needlefelting.ru/gdt/video/output.m3u8" as="fetch" crossorigin>

    <style>
        /* Стили для мобильного меню */
        #mobile-menu {
            transition: opacity 0.3s ease-in-out;
            pointer-events: none;
        }

        #mobile-menu:not(.hidden) {
            pointer-events: auto;
        }

        .mobile-menu-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 39;
            backdrop-filter: blur(2px);
        }
    </style>

    <style>
        /* Критические стили */
        .hero-bg { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%); }
        #callback-modal { display: none; }
        #callback-modal.show { display: flex; }
        .hyphenate { overflow-wrap: break-word; word-wrap: break-word; -webkit-hyphens: auto; -ms-hyphens: auto; hyphens: auto; }
        .phone-input.valid { border-color: #10b981; background-color: #f0fdf4; }
        .phone-input.invalid { border-color: #ef4444; background-color: #fef2f2; }
        .validation-message { display: none; }
        .validation-message.show { display: block; }

        /* Оптимизация анимаций */
        @media (prefers-reduced-motion: no-preference) {
            .pulse-slow { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .7; } }

        /* Стили для видео-плеера */
        .video-player {
            /* Улучшенное отображение контролов */
        }
        .video-player::-webkit-media-controls-panel {
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
        }
        .video-player::-webkit-media-controls-play-button,
        .video-player::-webkit-media-controls-volume-slider,
        .video-player::-webkit-media-controls-mute-button {
            filter: brightness(1.5);
        }
        /* Стили для состояния загрузки */
        .video-player:not([src]):not(.hls-attached) {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        /* Адаптивные стили */
        @media (max-width: 768px) {
            .video-player {
                max-height: 50vh;
            }
        }
        /* Кнопка Play поверх видео */
        .video-play-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.2);
            z-index: 10;
            cursor: pointer;
            transition: background 0.2s;
        }
        .video-play-overlay:hover {
            background: rgba(0,0,0,0.3);
        }
        .video-play-overlay .play-icon-wrap {
            background: rgba(255,255,255,0.9);
            border-radius: 9999px;
            padding: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }
        .video-play-overlay:hover .play-icon-wrap {
            transform: scale(1.1);
        }
        @media (min-width: 768px) {
            .video-play-overlay .play-icon-wrap { padding: 1.5rem; }
        }
    </style>

    @yield('styles')
</head>
<body class="bg-gray-50 text-gray-800 overflow-x-hidden">
<!-- Запасные стили для шрифтов -->
<noscript>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</noscript>

@include('partials.header')

<main>
    @yield('content')
</main>

@include('partials.footer')
@include('partials.callback-modal')

<!-- Плавающая кнопка -->
<button onclick="openCallback()"
        class="fixed bottom-6 right-6 md:bottom-8 md:right-8 bg-gradient-to-r from-secondary-500 to-secondary-600 text-white rounded-full p-3 md:p-4 lg:p-5 shadow-xl md:shadow-2xl z-40 hover:shadow-2xl md:hover:shadow-3xl transform hover:scale-110 transition pulse-slow"
        aria-label="Заказать звонок"
        id="floating-callback-btn">
    <svg class="w-5 h-5 md:w-6 md:h-6 lg:w-7 lg:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
    </svg>
    <span class="sr-only">Заказать звонок</span>
</button>

<!-- ====== ГЛАВНЫЙ СКРИПТ ====== -->
<script>
    // CSRF токен для AJAX запросов
    window.csrfToken = "{{ csrf_token() }}";

    // Объект состояния приложения
    const AppState = {
        isMobileMenuOpen: false,
        isCallbackModalOpen: false
    };

    // ============================
    // 1. ВИДЕО-ПЛЕЕР (HLS.js)
    // ============================
    window.initVideoPlayer = function () {
        const video = document.getElementById('hero-video');
        if (!video) {
            // Видео нет на этой странице — выходим
            return;
        }
        if (typeof Hls === 'undefined') {
            console.error('HLS.js не загружен');
            return;
        }

        const videoSrc = video.dataset.src || 'https://cdn.needlefelting.ru/gdt/video/output.m3u8';
        const videoId = video.dataset.videoId || 'repair-process';
        const storageKey = `video_${videoId}_position`;

        let hls = null;
        let playOverlay = null;

        // --- Восстановление позиции ---
        function restorePosition() {
            const saved = localStorage.getItem(storageKey);
            if (!saved) return;
            const time = parseFloat(saved);
            if (isFinite(time) && time > 0 && (!video.duration || time < video.duration)) {
                try {
                    video.currentTime = time;
                } catch (e) {
                    console.warn('Не удалось восстановить позицию видео:', e);
                }
            }
        }

        // --- Попытка автовоспроизведения ---
        function tryPlay() {
            const playPromise = video.play();
            if (playPromise !== undefined) {
                playPromise.catch(error => {
                    console.log('Автовоспроизведение заблокировано:', error);
                    showPlayOverlay();
                });
            }
        }

        // --- Кастомная кнопка Play поверх видео ---
        function showPlayOverlay() {
            if (playOverlay) return;
            const container = video.parentElement;
            if (!container) return;

            container.style.position = 'relative';
            playOverlay = document.createElement('div');
            playOverlay.className = 'video-play-overlay';
            playOverlay.innerHTML = `
                <div class="play-icon-wrap">
                    <svg class="w-8 h-8 md:w-12 md:h-12 text-primary-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </div>
            `;
            playOverlay.addEventListener('click', function () {
                video.play().catch(err => console.warn('Play error:', err));
                hidePlayOverlay();
            });
            container.appendChild(playOverlay);
        }

        function hidePlayOverlay() {
            if (playOverlay) {
                playOverlay.remove();
                playOverlay = null;
            }
        }

        // --- Сохранение позиции ---
        function savePosition() {
            if (!video.paused) {
                localStorage.setItem(storageKey, video.currentTime.toString());
            }
        }

        // --- Инициализация HLS ---
        if (Hls.isSupported()) {
            hls = new Hls({
                // Можно добавить настройки при необходимости
            });
            hls.loadSource(videoSrc);
            hls.attachMedia(video);
            video.classList.add('hls-attached');

            hls.on(Hls.Events.MANIFEST_PARSED, function () {
                console.log('✅ HLS манифест загружен');
                restorePosition();
                tryPlay();
            });

            hls.on(Hls.Events.ERROR, function (event, data) {
                if (!data.fatal) return;
                console.error('❌ Фатальная ошибка HLS:', data);
                switch (data.type) {
                    case Hls.ErrorTypes.NETWORK_ERROR:
                        hls.startLoad();
                        break;
                    case Hls.ErrorTypes.MEDIA_ERROR:
                        hls.recoverMediaError();
                        break;
                    default:
                        hls.destroy();
                        break;
                }
            });
        }
        // --- Safari: нативная поддержка HLS ---
        else if (video.canPlayType('application/vnd.apple.mpegurl')) {
            video.src = videoSrc;
            video.addEventListener('loadedmetadata', function () {
                restorePosition();
                tryPlay();
            });
        } else {
            console.error('❌ Ваш браузер не поддерживает HLS');
            return;
        }

        // --- Слушатели сохранения позиции ---
        video.addEventListener('pause', savePosition);
        video.addEventListener('ended', function () {
            localStorage.removeItem(storageKey);
        });

        // Сохраняем каждые 5 секунд во время воспроизведения
        video.addEventListener('timeupdate', function () {
            if (!video.paused) {
                const currentTime = Math.floor(video.currentTime);
                if (currentTime % 5 === 0) {
                    localStorage.setItem(storageKey, video.currentTime.toString());
                }
            }
        });

        window.addEventListener('beforeunload', savePosition);

        // Скрываем overlay, если видео пошло играть
        video.addEventListener('playing', hidePlayOverlay);

        // SPA-навигация: сохраняем позицию
        if (typeof window.history !== 'undefined') {
            const originalPushState = window.history.pushState;
            const originalReplaceState = window.history.replaceState;

            window.history.pushState = function () {
                savePosition();
                return originalPushState.apply(window.history, arguments);
            };
            window.history.replaceState = function () {
                savePosition();
                return originalReplaceState.apply(window.history, arguments);
            };
            window.addEventListener('popstate', savePosition);
        }
    };

    // ============================
    // 2. МОДАЛКА CALLBACK
    // ============================
    const callbackModal = document.getElementById('callback-modal');

    function openCallback() {
        if (!callbackModal) return;
        callbackModal.classList.add('show');
        document.body.style.overflow = 'hidden';
        AppState.isCallbackModalOpen = true;
        const firstInput = callbackModal.querySelector('input');
        if (firstInput) setTimeout(() => firstInput.focus(), 100);
    }

    function closeCallback() {
        if (!callbackModal) return;
        callbackModal.classList.remove('show');
        document.body.style.overflow = '';
        AppState.isCallbackModalOpen = false;
    }

    // ============================
    // 3. УВЕДОМЛЕНИЯ
    // ============================
    function showNotification(message, type = 'info') {
        document.querySelectorAll('.custom-notification').forEach(el => el.remove());

        const notification = document.createElement('div');
        notification.className = `custom-notification fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-xl transform transition-all duration-300 ${
            type === 'success' ? 'bg-green-500 text-white' :
                type === 'error' ? 'bg-red-500 text-white' : 'bg-blue-500 text-white'
        }`;
        notification.textContent = message;
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(100%)';
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateX(0)';
        }, 10);

        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) notification.parentNode.removeChild(notification);
            }, 300);
        }, 5000);

        notification.addEventListener('click', () => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) notification.parentNode.removeChild(notification);
            }, 300);
        });
    }

    // ============================
    // 4. МАСКА ТЕЛЕФОНА
    // ============================
    function initPhoneInput() {
        const phoneInput = document.getElementById('phone-input');
        if (!phoneInput) return;

        const newPhoneInput = phoneInput.cloneNode(true);
        phoneInput.parentNode.replaceChild(newPhoneInput, phoneInput);

        newPhoneInput.addEventListener('input', function (e) {
            const value = e.target.value;
            const digits = value.replace(/\D/g, '');
            if (digits.length >= 10) {
                e.target.classList.add('border-green-500');
                e.target.classList.remove('border-red-500');
            } else if (value.length > 0) {
                e.target.classList.add('border-red-500');
                e.target.classList.remove('border-green-500');
            } else {
                e.target.classList.remove('border-green-500', 'border-red-500');
            }
        });

        newPhoneInput.addEventListener('blur', function (e) {
            let value = e.target.value.trim();
            if (value && !value.startsWith('+') && /^\d/.test(value)) {
                if (value.startsWith('8')) {
                    e.target.value = '+7' + value.substring(1);
                } else {
                    e.target.value = '+' + value;
                }
            }
        });

        newPhoneInput.setAttribute('title', 'Введите номер телефона. Пример: +375291234567 или 80291234567');
        console.log('📱 Поле телефона инициализировано');
    }

    // ============================
    // 5. ОТПРАВКА ФОРМЫ
    // ============================
    function initFormHandler() {
        const form = document.getElementById('callback-form');
        if (!form) {
            console.error('❌ Форма не найдена');
            return;
        }

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            e.stopPropagation();

            const submitBtn = document.getElementById('submit-btn');
            if (!submitBtn) return;

            const phoneInput = document.getElementById('phone-input');
            const nameInput = form.querySelector('input[name="name"]');
            if (!phoneInput || !nameInput) return;

            const name = nameInput.value.trim();
            const phone = phoneInput.value.trim();

            if (!name) {
                showNotification('Пожалуйста, введите ваше имя', 'error');
                nameInput.focus();
                return;
            }
            if (!phone) {
                showNotification('Пожалуйста, введите номер телефона', 'error');
                phoneInput.focus();
                return;
            }
            const phoneDigits = phone.replace(/\D/g, '');
            if (phoneDigits.length < 10) {
                showNotification('Введите корректный номер телефона (минимум 10 цифр)', 'error');
                phoneInput.focus();
                return;
            }

            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Отправка...';
            submitBtn.classList.add('opacity-70');

            try {
                const params = new URLSearchParams();
                params.append('_token', window.csrfToken);
                params.append('name', name);

                let normalizedPhone = phone;
                if (phone.startsWith('8') && phoneDigits.length === 11) {
                    normalizedPhone = '+375' + phoneDigits.substring(2);
                } else if (!phone.startsWith('+') && phoneDigits.length >= 10) {
                    normalizedPhone = '+' + phoneDigits;
                }
                params.append('phone', normalizedPhone);
                params.append('page', window.location.href);
                params.append('antispam', '');

                const utmParams = localStorage.getItem('utm_params')
                    ? JSON.parse(localStorage.getItem('utm_params'))
                    : {};
                Object.entries(utmParams).forEach(([key, value]) => {
                    params.append(key, value);
                });

                const response = await fetch('{{ route("callback.submit") }}', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken,
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                    },
                    body: params.toString(),
                    credentials: 'same-origin'
                });

                const responseText = await response.text();
                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (parseError) {
                    console.error('❌ Ошибка парсинга JSON:', parseError, responseText);
                    throw new Error('Неверный формат ответа от сервера');
                }

                if (response.ok && data.success) {
                    showNotification(data.message || '✅ Заявка отправлена! Мы свяжемся с вами в ближайшее время.', 'success');

                    // Аналитика
                    try {
                        if (typeof gtag !== 'undefined') {
                            gtag('event', 'callback_request', {
                                event_category: 'Lead',
                                event_label: 'Callback Form',
                                value: 1,
                                callback_id: data.callback_id,
                                service: document.querySelector('input[name="service"]')?.value || 'unknown',
                                page_path: window.location.pathname,
                                page_title: document.title,
                                ...utmParams
                            });
                        }
                        if (typeof ym !== 'undefined' && window.YM_COUNTER_ID) {
                            ym(window.YM_COUNTER_ID, 'reachGoal', 'callback_request', {
                                callback_id: data.callback_id,
                                service: document.querySelector('input[name="service"]')?.value || 'unknown',
                                ...utmParams
                            });
                        }
                        if (typeof fbq !== 'undefined') {
                            fbq('track', 'Lead', {
                                value: 1,
                                currency: 'BYN',
                                callback_id: data.callback_id,
                                content_name: document.title
                            });
                        }
                        if (typeof VK !== 'undefined') {
                            VK.Goal('lead', { callback_id: data.callback_id });
                        }
                    } catch (analyticsError) {
                        console.error('❌ Ошибка отправки в аналитику:', analyticsError);
                    }

                    setTimeout(() => {
                        form.reset();
                        closeCallback();
                    }, 1500);
                } else {
                    let errorMessage = data.message || 'Ошибка отправки формы';
                    if (data.errors) {
                        const firstError = Object.values(data.errors)[0];
                        if (firstError && firstError[0]) errorMessage = firstError[0];
                    }
                    throw new Error(errorMessage);
                }
            } catch (error) {
                console.error('❌ Ошибка при отправке формы:', error);
                if (error.message.includes('Failed to fetch') || error.message.includes('Network')) {
                    showNotification('🔗 Не удалось подключиться к серверу. Проверьте соединение.', 'error');
                } else {
                    showNotification('❌ Ошибка: ' + error.message, 'error');
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
                submitBtn.classList.remove('opacity-70');
            }
        });

        console.log('✅ Обработчик формы инициализирован');
    }

    // ============================
    // 6. DOMContentLoaded
    // ============================
    document.addEventListener('DOMContentLoaded', function () {
        console.log('📄 DOM загружен, инициализация...');

        // Модалка
        callbackModal?.addEventListener('click', function (event) {
            if (event.target === callbackModal) closeCallback();
        });

        // Поле телефона
        initPhoneInput();

        // Форма
        initFormHandler();

        // Если HLS.js уже загрузился до DOMContentLoaded — инициализируем видео
        // (на случай, если onload сработал раньше)
        if (typeof Hls !== 'undefined') {
            initVideoPlayer();
        }
        // Иначе initVideoPlayer вызовется через onload у скрипта HLS.js

        // Тестовая проверка формы (для localhost)
        setTimeout(() => {
            const form = document.getElementById('callback-form');
            const phoneInput = document.getElementById('phone-input');
            const nameInput = form?.querySelector('input[name="name"]');

            console.log('  Форма найдена:', !!form);
            console.log('  Поле телефона:', phoneInput ? 'найдено' : 'не найдено');
            console.log('  Поле имени:', nameInput ? 'найдено' : 'не найдено');

            if (phoneInput && !phoneInput.value && window.location.hostname.includes('localhost')) {
                phoneInput.value = '+375291234567';
            }
            if (nameInput && !nameInput.value && window.location.hostname.includes('localhost')) {
                nameInput.value = 'Тестовый пользователь';
            }
        }, 500);

        if ('requestIdleCallback' in window) {
            requestIdleCallback(() => console.log('💤 Отложенные ресурсы загружены'));
        }
    });

    // Закрытие по Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && AppState.isCallbackModalOpen) closeCallback();
    });

    // Оптимизация производительности при скролле
    let scrollTimeout;
    window.addEventListener('scroll', function () {
        const btn = document.getElementById('floating-callback-btn');
        if (!btn) return;
        btn.style.transform = 'translateY(10px)';
        btn.style.opacity = '0.8';
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            btn.style.transform = '';
            btn.style.opacity = '';
        }, 100);
    }, { passive: true });
</script>

<!-- Яндекс Метрика -->
<script type="text/javascript">
    (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
    (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

    ym(39907965, "init", {
        clickmap: true,
        trackLinks: true,
        accurateTrackBounce: true,
        webvisor: true,
        triggerEvent: true
    });
    console.log('✅ Яндекс Метрика инициализирована, счетчик 39907965');
</script>

<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-29WCNVETJ4"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-29WCNVETJ4');
    console.log('✅ Google Analytics инициализирован');
</script>

<!-- Глобальные переменные -->
<script>
    window.YM_COUNTER_ID = 39907965;
    window.YM_LOADED = false;

    function checkYM() {
        if (typeof ym !== 'undefined' && typeof ym.a !== 'undefined') {
            window.YM_LOADED = true;
            console.log('✅ Яндекс Метрика полностью готова к работе');
        } else {
            setTimeout(checkYM, 100);
        }
    }
    setTimeout(checkYM, 500);
</script>

@include('partials.popup')
</body>
</html>
