<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>

<body>

    <section id="first-section" class="w-screen h-screen flex relative overflow-hidden">
        <!-- Левое фото (триггер) -->
        <div class="flex-1 h-full hover-trigger-left">
            <img class="w-full h-full object-cover" src="{{ asset('img/header/1.png') }}" alt="">
        </div>

        <!-- Правое фото (триггер) -->
        <div class="flex-1 h-full hover-trigger-right">
            <img class="w-full h-full object-cover" src="{{ asset('img/header/5.png') }}" alt="">
        </div>

        <!-- Центральная платформа (только rotation здесь) -->
        <div class="absolute top-1/2 left-1/2 platform-container pointer-events-none"
            style="transform: translate(-50%, -50%) rotate(15deg); max-width: 60vw; width: 100%; height: 150vh;">

            <div class="flex h-full">
                <!-- Фото 2 -->
                <div class="flex-1 pointer-events-auto">
                    <div class="w-full h-full overflow-hidden platform-img-2">
                        <img class="w-full h-full object-cover transition-transform duration-500 ease-out"
                            src="{{ asset('img/header/2.png') }}" alt="">
                    </div>
                </div>

                <!-- Фото 3 -->
                <div class="flex-1 pointer-events-auto">
                    <div class="w-full h-full overflow-hidden platform-img-3">
                        <img class="w-full h-full object-cover transition-transform duration-500 ease-out"
                            src="{{ asset('img/header/3.png') }}" alt="">
                    </div>
                </div>

                <!-- Фото 4 -->
                <div class="flex-1 pointer-events-auto">
                    <div class="w-full h-full overflow-hidden platform-img-4">
                        <img class="w-full h-full object-cover transition-transform duration-500 ease-out"
                            src="{{ asset('img/header/4.png') }}" alt="">
                    </div>
                </div>
            </div>

        </div>

        <!-- Текст -->
        <div class="w-full h-full absolute flex justify-center items-center pointer-events-none">
            <div class="text-[252px] leading-[252px] text-center font-black">
                <div class="flex gap-10">
                    <div class="gap-0 m-0">
                        <span class="text-custom" style="z-index: 3; position: relative;">O</span>
                        <span class="text-custom harp" style="z-index: 2; position: relative;">L</span>
                        <span class="text-custom harp" style="z-index: 1; position: relative;">D</span>
                    </div>
                    <div>
                        <span class="text-custom" style="z-index: 4; position: relative;">L</span>
                        <span class="text-custom harp" style="z-index: 3; position: relative;">I</span>
                        <span class="text-custom harp" style="z-index: 2; position: relative;">N</span>
                        <span class="text-custom harp" style="z-index: 1; position: relative;">E</span>
                    </div>
                </div>
                <div>
                    <span class="text-custom" style="z-index: 4; position: relative;">C</span>
                    <span class="text-custom harp" style="z-index: 3; position: relative;">R</span>
                    <span class="text-custom harp" style="z-index: 2; position: relative;">E</span>
                    <span class="text-custom harp" style="z-index: 1; position: relative;">W</span>
                </div>
            </div>
        </div>

        <!-- Overlay -->
        <div class="absolute inset-0 pointer-events-none z-30"
            style="box-shadow: inset 0 200px 150px rgba(0, 0, 0, 0.6), inset 0 -200px 150px rgba(0, 0, 0, 0.6), inset 0 0 100px rgba(0, 0, 0, 0.4);">
        </div>


    </section>



    <section id="second-section" class="w-full">
        <div class="container">
            <section class="gallery">

                <div class="frame">
                    <div class="frame__content">
                        <h2>OLD LINE</h2>
                    </div>
                </div>

                <div class="frame">
                    <div class="frame__content">
                        <div class="frame-media frame-media_left" style="background-image: url(img/1.jpg)"></div>
                    </div>
                </div>

                <div class="frame frame_bg">
                    <div class="frame__content">
                        <video class="frame-media frame-media_right" src="media/video_optimized.mp4" autoplay loop
                            muted></video>
                    </div>
                </div>

                <div class="frame"></div>

                <div class="frame">
                    <div class="frame__content text-right">
                        <h3>Pure planet</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur elit adipisicing. Nemo fugit, rerum dolorem assumenda
                            consequatur dicta error iure laboriosam temporibus.</p>
                    </div>
                </div>

                <div class="frame frame_bg">
                    <div class="frame__content">
                        <div class="frame-media frame-media_left" style="background-image: url(img/2.jpg)"></div>
                    </div>
                </div>

                <div class="frame"></div>

                <div class="frame frame_bg">
                    <div class="frame__content">
                        <div class="frame-media frame-media_right" style="background-image: url(img/3.jpg)"></div>
                    </div>
                </div>

                <div class="frame"></div>

                <div class="frame">
                    <div class="frame__content text-left">
                        <h3>Ask the Mountains</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur elit. Rerum dolorem assumenda consequatur dicta error
                            iure laboriosam temporibus omnis quae eaque aliquam esse unde accusamus dolores non soluta.
                        </p>
                    </div>
                </div>

                <div class="frame frame_bg">
                    <div class="frame__content">
                        <div class="frame-media frame-media_right" style="background-image: url(img/4.jpg)"></div>
                    </div>
                </div>

                <div class="frame">
                    <div class="frame__content">
                        <video class="frame-media frame-media_left" src="media/video_optimized.mp4" autoplay loop
                            muted></video>
                    </div>
                </div>

                <div class="frame"></div>
                <div class="frame"></div>

                <div class="frame frame_bg">
                    <div class="frame__content">
                        <div class="frame-media frame-media_right" style="background-image: url(img/5.jpg)"></div>
                    </div>
                </div>

                <div class="frame frame_bg">
                    <div class="frame__content">
                        <video class="frame-media" src="media/video_optimized.mp4" autoplay loop muted></video>
                    </div>
                </div>

                <div class="frame"></div>
                <div class="frame"></div>

                <div class="frame">
                    <div class="frame__content">© WebDesign Master</div>
                </div>

            </section>
        </div>

        <img class="soundbutton paused" src="img/sound.gif" alt="Alt">
        <audio class="audio" src="media/ambient.mp3" loop></audio>
    </section>


    <section id="third-section" class="w-screen relative bg-[#FBF6C8] z-20 min-h-screen overflow-hidden">
        <!-- Декоративные брутальные элементы -->
        <div class="absolute top-40 left-20 w-64 h-2 bg-[#FF003C] rotate-[-15deg]"></div>
        <div class="absolute bottom-40 right-32 w-2 h-96 bg-black"></div>
        <div
            class="absolute top-1/2 left-10 text-[400px] font-black text-black opacity-[0.02] select-none pointer-events-none">
            X</div>

        <div class="max-w-[1600px] mx-auto px-12 py-32 relative z-10">

            <!-- Основной заголовок -->
            <div class="mb-48">
                <div class="flex items-center gap-8 mb-8">
                    <div class="w-3 h-3 bg-[#FF003C] animate-pulse"></div>
                    <span class="text-xs font-mono uppercase tracking-[0.8em] text-gray-600">MUSIC PRODUCTION</span>
                </div>

                <h2 class="text-[220px] leading-[0.8] font-black text-black mb-4">
                    OLD
                </h2>
                <h2 class="text-[220px] leading-[0.8] font-black text-transparent ml-32"
                    style="-webkit-text-stroke: 4px #FF003C; text-stroke: 4px #FF003C;">
                    LINE
                </h2>
                <div class="flex items-center gap-8 mt-12 ml-8">
                    <div class="w-96 h-1 bg-gradient-to-r from-[#FF003C] to-transparent"></div>
                    <span class="text-4xl font-black uppercase text-black">CREW</span>
                </div>
            </div>

            <!-- Основной контент -->
            <div class="grid grid-cols-12 gap-16">

                <!-- Левая колонка - описание -->
                <div class="col-span-12 md:col-span-5">
                    <div class="sticky top-32">
                        <div class="relative mb-16">
                            <div class="absolute -left-6 top-0 w-1 h-full bg-[#FF003C]"></div>
                            <p class="text-2xl leading-relaxed text-gray-700 font-light">
                                Команда профессионалов, создающая звуковые ландшафты и визуальные истории для артистов и
                                брендов.
                            </p>
                        </div>

                        <div class="space-y-8">
                            <div class="group cursor-pointer">
                                <div class="flex items-baseline gap-6 mb-3">
                                    <span
                                        class="text-6xl font-black text-black group-hover:text-[#FF003C] transition-colors">01</span>
                                    <h3 class="text-3xl font-black uppercase text-black">PRODUCTION</h3>
                                </div>
                                <p class="text-sm font-mono text-gray-600 leading-relaxed pl-24">
                                    Запись, сведение, мастеринг. Полный цикл производства треков.
                                </p>
                            </div>

                            <div class="group cursor-pointer">
                                <div class="flex items-baseline gap-6 mb-3">
                                    <span
                                        class="text-6xl font-black text-black group-hover:text-[#FF003C] transition-colors">02</span>
                                    <h3 class="text-3xl font-black uppercase text-black">VIDEO</h3>
                                </div>
                                <p class="text-sm font-mono text-gray-600 leading-relaxed pl-24">
                                    Клипы, лайв-съёмки, контент для соцсетей.
                                </p>
                            </div>

                            <div class="group cursor-pointer">
                                <div class="flex items-baseline gap-6 mb-3">
                                    <span
                                        class="text-6xl font-black text-black group-hover:text-[#FF003C] transition-colors">03</span>
                                    <h3 class="text-3xl font-black uppercase text-black">BRANDING</h3>
                                </div>
                                <p class="text-sm font-mono text-gray-600 leading-relaxed pl-24">
                                    Визуальная идентичность для музыкантов и лейблов.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Правая колонка - статистика -->
                <div class="col-span-12 md:col-span-7">
                    <div class="space-y-12">

                        <!-- Большой блок статистики -->
                        <div class="relative group cursor-pointer">
                            <div
                                class="absolute inset-0 bg-[#FF003C] translate-x-8 translate-y-8 group-hover:translate-x-12 group-hover:translate-y-12 transition-transform duration-300">
                            </div>
                            <div class="relative bg-white border-8 border-black p-16">
                                <div class="flex items-end justify-between mb-8">
                                    <div>
                                        <div class="text-[180px] leading-none font-black text-black">150</div>
                                        <div class="text-2xl font-black uppercase tracking-wider text-black">ПРОЕКТОВ
                                        </div>
                                    </div>
                                    <div class="w-32 h-32 bg-black"></div>
                                </div>
                                <div class="h-2 bg-gradient-to-r from-black via-[#FF003C] to-transparent"></div>
                            </div>
                        </div>

                        <!-- Три маленьких блока -->
                        <div class="grid grid-cols-3 gap-8">
                            <div class="relative">
                                <div class="absolute inset-0 bg-white translate-y-4"></div>
                                <div class="relative bg-[#FF003C] border-4 border-white p-8 text-center">
                                    <div class="text-5xl font-black text-white mb-2">50+</div>
                                    <div class="text-xs font-mono uppercase text-white">КЛИЕНТОВ</div>
                                </div>
                            </div>

                            <div class="relative">
                                <div class="absolute inset-0 bg-[#FF003C] translate-y-4"></div>
                                <div class="relative bg-white border-4 border-black p-8 text-center">
                                    <div class="text-5xl font-black text-black mb-2">8+</div>
                                    <div class="text-xs font-mono uppercase text-black">ЛЕТ</div>
                                </div>
                            </div>

                            <div class="relative">
                                <div class="absolute inset-0 bg-[#FF003C] translate-y-4"></div>
                                <div class="relative bg-white border-4 border-black p-8 text-center">
                                    <div class="text-5xl font-black text-black mb-2">15+</div>
                                    <div class="text-xs font-mono uppercase text-black">НАГРАД</div>
                                </div>
                            </div>
                        </div>

                        <!-- Цитата / манифест -->
                        <div class="border-4 border-black bg-white p-12 relative">
                            <div class="absolute -top-7 left-8 bg-[#FBF6C8] px-4 border-black border-4">
                                <span class="text-[#FF003C] text-4xl font-black">"</span>
                            </div>
                            <p class="text-3xl font-black uppercase text-black leading-tight">
                                МЫ СОЗДАЁМ НЕ ПРОСТО ЗВУК.<br />
                                МЫ СОЗДАЁМ<br />
                                <span class="text-[#FF003C]">ВПЕЧАТЛЕНИЯ</span>
                            </p>
                            <div class="absolute -bottom-7 right-8 bg-[#FBF6C8] px-4 border-black border-4">
                                <span class="text-[#FF003C] text-4xl font-black">"</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- CTA внизу -->
            <div class="mt-48 relative">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-mono uppercase tracking-[0.5em] text-gray-600 mb-4">GET IN TOUCH</div>
                        <h3 class="text-7xl font-black uppercase text-black mb-4">ГОТОВЫ<br />НАЧАТЬ?</h3>
                    </div>
                    <button class="relative group">
                        <div
                            class="absolute inset-0 bg-black translate-x-4 translate-y-4 group-hover:translate-x-6 group-hover:translate-y-6 transition-transform">
                        </div>
                        <div class="relative bg-[#FF003C] border-4 border-black px-16 py-8">
                            <span class="text-3xl font-black uppercase text-white">СВЯЗАТЬСЯ</span>
                        </div>
                    </button>
                </div>

                <div class="mt-16 flex items-center gap-8">
                    <div class="flex-1 h-1 bg-gradient-to-r from-[#FF003C] to-transparent"></div>
                    <span class="text-xs font-mono text-gray-600">EST. 2016 — ASHGABAT</span>
                </div>
            </div>

        </div>
    </section>

    <section id="fourth-section" class="w-screen min-h-screen bg-black relative overflow-hidden">
        <!-- Фоновая сетка -->
        <div class="absolute inset-0 opacity-[0.02]"
            style="background-image: repeating-linear-gradient(0deg, #fff 0px, #fff 1px, transparent 1px, transparent 30px), 
                repeating-linear-gradient(90deg, #fff 0px, #fff 1px, transparent 1px, transparent 30px);">
        </div>

        <!-- Декоративные элементы -->
        <div class="absolute top-20 right-40 w-2 h-80 bg-[#FF003C]"></div>
        <div class="absolute bottom-40 left-20 w-96 h-2 bg-white rotate-12"></div>
        <div
            class="absolute top-1/3 right-10 text-[300px] font-black text-white opacity-[0.02] select-none pointer-events-none">
            ♪</div>

        <div class="max-w-[1800px] mx-auto px-12 py-32 relative z-10">

            <!-- Заголовок секции -->
            <div class="mb-32">
                <div class="flex items-center gap-6 mb-6">
                    <div class="w-3 h-3 bg-[#FF003C] rounded-full animate-pulse"></div>
                    <span class="text-xs font-mono uppercase tracking-[0.8em] text-gray-500">LATEST RELEASES</span>
                </div>

                <h2 class="text-[180px] leading-[0.85] font-black text-white mb-4">
                    TRACKS
                </h2>

                <div class="flex items-center gap-8 ml-4">
                    <div class="w-72 h-1 bg-gradient-to-r from-[#FF003C] to-transparent"></div>
                    <span class="text-2xl font-mono text-gray-600">2024 — 2025</span>
                </div>
            </div>

            <!-- Список треков -->
            <div class="space-y-8">

                <!-- Трек 1 -->
                <div class="group relative cursor-pointer">
                    <div
                        class="absolute inset-0 bg-[#FF003C] translate-x-4 translate-y-4 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    </div>
                    <div
                        class="relative bg-black border-4 border-white group-hover:border-[#FF003C] transition-all duration-300 p-8 flex items-center justify-between">

                        <div class="flex items-center gap-12">
                            <!-- Номер -->
                            <div
                                class="text-6xl font-black text-white group-hover:text-[#FF003C] transition-colors w-24 text-center">
                                01
                            </div>

                            <!-- Обложка -->
                            <div
                                class="w-32 h-32 bg-white border-4 border-white group-hover:border-[#FF003C] overflow-hidden transition-all duration-300">
                                <img src="{{ asset('img/tracks/track1.jpg') }}"
                                    class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all"
                                    alt="Track 1">
                            </div>

                            <!-- Информация -->
                            <div>
                                <h3
                                    class="text-4xl font-black uppercase text-white mb-2 group-hover:text-[#FF003C] transition-colors">
                                    NIGHT DRIVE
                                </h3>
                                <p class="text-sm font-mono text-gray-500 uppercase tracking-wider">
                                    OLD LINE CREW × FEATURE ARTIST
                                </p>
                                <div class="flex items-center gap-6 mt-3">
                                    <span class="text-xs font-mono text-gray-600">03:45</span>
                                    <span class="text-xs font-mono text-gray-600">•</span>
                                    <span class="text-xs font-mono text-gray-600">TRAP / HIP-HOP</span>
                                </div>
                            </div>
                        </div>

                        <!-- Кнопки -->
                        <div class="flex items-center gap-4">
                            <button
                                class="w-16 h-16 bg-white group-hover:bg-[#FF003C] border-4 border-white flex items-center justify-center transition-all">
                                <svg class="w-6 h-6 text-black group-hover:text-white transition-colors"
                                    fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </button>

                            <button
                                class="w-16 h-16 bg-black border-4 border-white group-hover:border-[#FF003C] flex items-center justify-center transition-all">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Трек 2 -->
                <div class="group relative cursor-pointer">
                    <div
                        class="absolute inset-0 bg-[#FF003C] translate-x-4 translate-y-4 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    </div>
                    <div
                        class="relative bg-black border-4 border-white group-hover:border-[#FF003C] transition-all duration-300 p-8 flex items-center justify-between">

                        <div class="flex items-center gap-12">
                            <div
                                class="text-6xl font-black text-white group-hover:text-[#FF003C] transition-colors w-24 text-center">
                                02
                            </div>

                            <div
                                class="w-32 h-32 bg-white border-4 border-white group-hover:border-[#FF003C] overflow-hidden transition-all duration-300">
                                <img src="{{ asset('img/tracks/track2.jpg') }}"
                                    class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all"
                                    alt="Track 2">
                            </div>

                            <div>
                                <h3
                                    class="text-4xl font-black uppercase text-white mb-2 group-hover:text-[#FF003C] transition-colors">
                                    LOST IN FLAMES
                                </h3>
                                <p class="text-sm font-mono text-gray-500 uppercase tracking-wider">
                                    OLD LINE CREW
                                </p>
                                <div class="flex items-center gap-6 mt-3">
                                    <span class="text-xs font-mono text-gray-600">04:12</span>
                                    <span class="text-xs font-mono text-gray-600">•</span>
                                    <span class="text-xs font-mono text-gray-600">PHONK / EXPERIMENTAL</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <button
                                class="w-16 h-16 bg-white group-hover:bg-[#FF003C] border-4 border-white flex items-center justify-center transition-all">
                                <svg class="w-6 h-6 text-black group-hover:text-white transition-colors"
                                    fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </button>

                            <button
                                class="w-16 h-16 bg-black border-4 border-white group-hover:border-[#FF003C] flex items-center justify-center transition-all">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Трек 3 -->
                <div class="group relative cursor-pointer">
                    <div
                        class="absolute inset-0 bg-[#FF003C] translate-x-4 translate-y-4 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    </div>
                    <div
                        class="relative bg-black border-4 border-white group-hover:border-[#FF003C] transition-all duration-300 p-8 flex items-center justify-between">

                        <div class="flex items-center gap-12">
                            <div
                                class="text-6xl font-black text-white group-hover:text-[#FF003C] transition-colors w-24 text-center">
                                03
                            </div>

                            <div
                                class="w-32 h-32 bg-white border-4 border-white group-hover:border-[#FF003C] overflow-hidden transition-all duration-300">
                                <img src="{{ asset('img/tracks/track3.jpg') }}"
                                    class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all"
                                    alt="Track 3">
                            </div>

                            <div>
                                <h3
                                    class="text-4xl font-black uppercase text-white mb-2 group-hover:text-[#FF003C] transition-colors">
                                    UNDERGROUND KINGS
                                </h3>
                                <p class="text-sm font-mono text-gray-500 uppercase tracking-wider">
                                    OLD LINE CREW × COLLECTIVE
                                </p>
                                <div class="flex items-center gap-6 mt-3">
                                    <span class="text-xs font-mono text-gray-600">03:28</span>
                                    <span class="text-xs font-mono text-gray-600">•</span>
                                    <span class="text-xs font-mono text-gray-600">DRILL / DARK TRAP</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <button
                                class="w-16 h-16 bg-white group-hover:bg-[#FF003C] border-4 border-white flex items-center justify-center transition-all">
                                <svg class="w-6 h-6 text-black group-hover:text-white transition-colors"
                                    fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </button>

                            <button
                                class="w-16 h-16 bg-black border-4 border-white group-hover:border-[#FF003C] flex items-center justify-center transition-all">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Трек 4 -->
                <div class="group relative cursor-pointer">
                    <div
                        class="absolute inset-0 bg-[#FF003C] translate-x-4 translate-y-4 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    </div>
                    <div
                        class="relative bg-black border-4 border-white group-hover:border-[#FF003C] transition-all duration-300 p-8 flex items-center justify-between">

                        <div class="flex items-center gap-12">
                            <div
                                class="text-6xl font-black text-white group-hover:text-[#FF003C] transition-colors w-24 text-center">
                                04
                            </div>

                            <div
                                class="w-32 h-32 bg-white border-4 border-white group-hover:border-[#FF003C] overflow-hidden transition-all duration-300">
                                <img src="{{ asset('img/tracks/track4.jpg') }}"
                                    class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all"
                                    alt="Track 4">
                            </div>

                            <div>
                                <h3
                                    class="text-4xl font-black uppercase text-white mb-2 group-hover:text-[#FF003C] transition-colors">
                                    NEON SHADOWS
                                </h3>
                                <p class="text-sm font-mono text-gray-500 uppercase tracking-wider">
                                    OLD LINE CREW
                                </p>
                                <div class="flex items-center gap-6 mt-3">
                                    <span class="text-xs font-mono text-gray-600">03:56</span>
                                    <span class="text-xs font-mono text-gray-600">•</span>
                                    <span class="text-xs font-mono text-gray-600">SYNTHWAVE / RAP</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <button
                                class="w-16 h-16 bg-white group-hover:bg-[#FF003C] border-4 border-white flex items-center justify-center transition-all">
                                <svg class="w-6 h-6 text-black group-hover:text-white transition-colors"
                                    fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </button>

                            <button
                                class="w-16 h-16 bg-black border-4 border-white group-hover:border-[#FF003C] flex items-center justify-center transition-all">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>

            </div>

            <!-- CTA внизу -->
            <div class="mt-32 relative">
                <div class="border-4 border-white p-16 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-mono uppercase tracking-[0.5em] text-gray-500 mb-4">MORE MUSIC</div>
                        <h3 class="text-6xl font-black uppercase text-white mb-2">СЛУШАЙ<br />ПОЛНЫЙ АЛЬБОМ</h3>
                    </div>
                    <button class="relative group">
                        <div
                            class="absolute inset-0 bg-white translate-x-4 translate-y-4 group-hover:translate-x-6 group-hover:translate-y-6 transition-transform">
                        </div>
                        <div class="relative bg-[#FF003C] border-4 border-white px-12 py-6">
                            <span class="text-2xl font-black uppercase text-white">SPOTIFY</span>
                        </div>
                    </button>
                </div>
            </div>

        </div>
    </section>

    <footer id="footer" class="w-screen bg-black relative overflow-hidden border-t-8 border-white">
    <!-- Фоновая сетка -->
    <div class="absolute inset-0 opacity-[0.02]" 
         style="background-image: repeating-linear-gradient(0deg, #fff 0px, #fff 1px, transparent 1px, transparent 40px), 
                repeating-linear-gradient(90deg, #fff 0px, #fff 1px, transparent 1px, transparent 40px);">
    </div>
    
    <!-- Декоративные элементы -->
    <div class="absolute top-20 left-40 w-96 h-2 bg-[#FF003C] rotate-[-5deg]"></div>
    <div class="absolute bottom-20 right-20 w-2 h-64 bg-white"></div>
    <div class="absolute top-1/2 left-1/4 text-[500px] font-black text-white opacity-[0.01] select-none pointer-events-none">OL</div>
    
    <div class="max-w-[1800px] mx-auto px-12 py-24 relative z-10">
        
        <!-- Верхняя часть -->
        <div class="grid grid-cols-12 gap-16 mb-32">
            
            <!-- Логотип и описание -->
            <div class="col-span-12 md:col-span-4">
                <div class="mb-12">
                    <h3 class="text-8xl font-black text-white leading-none mb-2">OLD</h3>
                    <h3 class="text-8xl font-black text-transparent leading-none" 
                        style="-webkit-text-stroke: 3px #FF003C; text-stroke: 3px #FF003C;">
                        LINE
                    </h3>
                    <div class="flex items-center gap-6 mt-4">
                        <div class="w-48 h-1 bg-gradient-to-r from-[#FF003C] to-transparent"></div>
                        <span class="text-2xl font-black uppercase text-white">CREW</span>
                    </div>
                </div>
                
                <p class="text-lg text-gray-400 leading-relaxed mb-8 font-light">
                    Создаём звуковые ландшафты<br/>
                    и визуальные истории<br/>
                    с 2016 года.
                </p>
                
                <div class="flex items-center gap-4">
                    <div class="w-4 h-4 bg-[#FF003C] animate-pulse"></div>
                    <span class="text-sm font-mono text-gray-600 uppercase tracking-wider">ASHGABAT, TURKMENISTAN</span>
                </div>
            </div>
            
            <!-- Навигация -->
            <div class="col-span-12 md:col-span-2">
                <h4 class="text-2xl font-black uppercase text-white mb-8 relative">
                    <span class="absolute -left-4 top-0 w-1 h-full bg-[#FF003C]"></span>
                    MENU
                </h4>
                <ul class="space-y-4">
                    <li>
                        <a href="#first-section" class="text-lg font-mono text-gray-400 hover:text-[#FF003C] transition-colors uppercase tracking-wide block">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="#second-section" class="text-lg font-mono text-gray-400 hover:text-[#FF003C] transition-colors uppercase tracking-wide block">
                            Gallery
                        </a>
                    </li>
                    <li>
                        <a href="#third-section" class="text-lg font-mono text-gray-400 hover:text-[#FF003C] transition-colors uppercase tracking-wide block">
                            About
                        </a>
                    </li>
                    <li>
                        <a href="#fourth-section" class="text-lg font-mono text-gray-400 hover:text-[#FF003C] transition-colors uppercase tracking-wide block">
                            Tracks
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Услуги -->
            <div class="col-span-12 md:col-span-3">
                <h4 class="text-2xl font-black uppercase text-white mb-8 relative">
                    <span class="absolute -left-4 top-0 w-1 h-full bg-[#FF003C]"></span>
                    SERVICES
                </h4>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3">
                        <div class="w-2 h-2 bg-white"></div>
                        <span class="text-lg font-mono text-gray-400 uppercase">Music Production</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-2 h-2 bg-white"></div>
                        <span class="text-lg font-mono text-gray-400 uppercase">Video Production</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-2 h-2 bg-white"></div>
                        <span class="text-lg font-mono text-gray-400 uppercase">Photography</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-2 h-2 bg-white"></div>
                        <span class="text-lg font-mono text-gray-400 uppercase">Branding</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-2 h-2 bg-white"></div>
                        <span class="text-lg font-mono text-gray-400 uppercase">Sound Design</span>
                    </li>
                </ul>
            </div>
            
            <!-- Контакты -->
            <div class="col-span-12 md:col-span-3">
                <h4 class="text-2xl font-black uppercase text-white mb-8 relative">
                    <span class="absolute -left-4 top-0 w-1 h-full bg-[#FF003C]"></span>
                    CONTACT
                </h4>
                
                <div class="space-y-6">
                    <div>
                        <div class="text-xs font-mono text-gray-600 uppercase mb-2">Email</div>
                        <a href="mailto:info@oldlinecrew.com" class="text-lg font-mono text-white hover:text-[#FF003C] transition-colors">
                            info@oldlinecrew.com
                        </a>
                    </div>
                    
                    <div>
                        <div class="text-xs font-mono text-gray-600 uppercase mb-2">Phone</div>
                        <a href="tel:+99312345678" class="text-lg font-mono text-white hover:text-[#FF003C] transition-colors">
                            +993 12 34-56-78
                        </a>
                    </div>
                    
                    <div>
                        <div class="text-xs font-mono text-gray-600 uppercase mb-4">Social</div>
                        <div class="flex items-center gap-4">
                            <!-- Instagram -->
                            <a href="#" class="w-12 h-12 bg-white hover:bg-[#FF003C] border-4 border-white flex items-center justify-center transition-all group">
                                <svg class="w-5 h-5 text-black group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>
                            
                            <!-- YouTube -->
                            <a href="#" class="w-12 h-12 bg-white hover:bg-[#FF003C] border-4 border-white flex items-center justify-center transition-all group">
                                <svg class="w-6 h-6 text-black group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                            </a>
                            
                            <!-- Telegram -->
                            <a href="#" class="w-12 h-12 bg-white hover:bg-[#FF003C] border-4 border-white flex items-center justify-center transition-all group">
                                <svg class="w-5 h-5 text-black group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                                </svg>
                            </a>
                            
                            <!-- Spotify -->
                            <a href="#" class="w-12 h-12 bg-white hover:bg-[#FF003C] border-4 border-white flex items-center justify-center transition-all group">
                                <svg class="w-5 h-5 text-black group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Разделитель -->
        <div class="mb-16">
            <div class="h-1 bg-gradient-to-r from-[#FF003C] via-white to-transparent"></div>
        </div>
        
        <!-- Нижняя часть -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-8">
            
            <div class="flex items-center gap-8">
                <span class="text-sm font-mono text-gray-600">© 2025 OLD LINE CREW</span>
                <div class="w-2 h-2 bg-gray-600"></div>
                <span class="text-sm font-mono text-gray-600 uppercase">All Rights Reserved</span>
            </div>
            
            <div class="flex items-center gap-8">
                <a href="#" class="text-sm font-mono text-gray-400 hover:text-white transition-colors uppercase tracking-wider">
                    Privacy Policy
                </a>
                <div class="w-2 h-2 bg-gray-600"></div>
                <a href="#" class="text-sm font-mono text-gray-400 hover:text-white transition-colors uppercase tracking-wider">
                    Terms of Use
                </a>
            </div>
            
        </div>
        
        <!-- Кнопка "Наверх" -->
        <div class="mt-16 flex justify-end">
            <a href="#first-section" class="relative group">
                <div class="absolute inset-0 bg-white translate-x-3 translate-y-3 group-hover:translate-x-4 group-hover:translate-y-4 transition-transform"></div>
                <div class="relative bg-[#FF003C] border-4 border-white px-8 py-4 flex items-center gap-4">
                    <span class="text-xl font-black uppercase text-white">BACK TO TOP</span>
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                </div>
            </a>
        </div>
        
    </div>
</footer>



</body>

</html>
