@extends('layouts.student', ['title' => $course->name])

@section('content')
<div class="flex-1 flex flex-col lg:flex-row min-h-[calc(100vh-4rem)] max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 gap-8" x-data="{ isSyllabusOpen: false }">
    
    <!-- Mobile Drawer Sidebar (Syllabus) -->
    <div x-show="isSyllabusOpen" 
         class="fixed inset-0 z-[100] lg:hidden" 
         style="display: none;"
         role="dialog" 
         aria-modal="true">
        
        <!-- Backdrop Overlay -->
        <div x-show="isSyllabusOpen"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="isSyllabusOpen = false"
             class="fixed inset-0 bg-slate-900/60 dark:bg-slate-950/80 backdrop-blur-sm"></div>

        <!-- Drawer Panel Container -->
        <div class="fixed inset-y-0 left-0 flex max-w-full pr-10">
            
            <!-- Drawer Panel -->
            <div x-show="isSyllabusOpen"
                 x-transition:enter="transform transition ease-in-out duration-300"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-300"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 @click.away="isSyllabusOpen = false"
                 class="w-screen max-w-[85vw] sm:max-w-md bg-white dark:bg-slate-800 shadow-2xl flex flex-col h-full">
                
                <!-- Drawer Header -->
                <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                    <div class="flex items-center space-x-2 text-slate-900 dark:text-white font-extrabold">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span class="text-sm font-bold">Danh sách bài học</span>
                    </div>
                    <button @click="isSyllabusOpen = false" 
                            class="p-2 rounded-xl text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Drawer Scrollable Content -->
                <div class="flex-1 overflow-y-auto p-5 space-y-6">
                    <!-- Course Title inside drawer -->
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                            {{ $course->name }}
                        </h2>
                    </div>

                    <!-- Progress box in drawer -->
                    <div class="bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800 p-4 space-y-3">
                        <div class="flex justify-between items-center text-xs font-bold text-slate-500 dark:text-slate-400">
                            <span>Tiến độ học tập</span>
                            <span class="text-indigo-650 dark:text-indigo-400 font-extrabold">{{ $progressPercent }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-600 dark:bg-indigo-500 rounded-full transition-all duration-350" style="width: {{ $progressPercent }}%"></div>
                        </div>
                    </div>

                    <!-- Course Modules List -->
                    <div class="space-y-4">
                        @foreach($course->modules as $modIndex => $module)
                            <div class="space-y-2">
                                <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 flex-shrink-0 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                    </svg>
                                    Mô-đun {{ $modIndex + 1 }}: {{ $module->title }}
                                </h3>
                                <ul class="space-y-1.5">
                                    @foreach($module->lessons as $les)
                                        <li>
                                            <a href="{{ route('student.lessons.classroom', $les->id) }}" 
                                               class="flex items-start space-x-3 p-2.5 rounded-xl text-xs transition {{ $lesson && $lesson->id === $les->id ? 'bg-indigo-50 dark:bg-slate-700 text-indigo-700 dark:text-white font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/30' }}">
                                                
                                                <!-- Checkbox status indicator -->
                                                <div class="mt-0.5 flex-shrink-0">
                                                    @if(in_array($les->id, $completedLessonIds))
                                                        <span class="text-emerald-500">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                        </span>
                                                    @else
                                                        <span class="text-slate-300 dark:text-slate-600">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <circle cx="12" cy="12" r="10" stroke-width="2.5"></circle>
                                                            </svg>
                                                        </span>
                                                    @endif
                                                </div>

                                                <span class="flex-1 leading-snug">{{ $les->title }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar: Course Outline (Desktop only, hidden on mobile) -->
    <aside class="hidden lg:flex lg:w-80 flex-shrink-0 flex-col space-y-6">
        
        <!-- Back Button -->
        <a href="{{ route('student.dashboard') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Quay lại bảng điều khiển
        </a>

        <!-- Progress Box -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 space-y-3 transition">
            <div class="flex justify-between items-center text-sm font-bold">
                <span class="text-slate-500 dark:text-slate-400">Tiến độ chung</span>
                <span id="lms-progress-text" class="text-indigo-600 dark:text-indigo-400">{{ $progressPercent }}%</span>
            </div>
            <div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                <div id="lms-progress-bar" class="h-full bg-indigo-600 dark:bg-indigo-500 rounded-full transition-all duration-350" style="width: {{ $progressPercent }}%"></div>
            </div>
            
            @if($hasCertificate || $progressPercent === 100)
                <div id="certificate-badge" class="mt-2 pt-2 border-t border-slate-100 dark:border-slate-700">
                    <a href="{{ route('student.courses.certificate', $course->id) }}" 
                        class="w-full py-2 px-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-center text-xs font-bold transition flex items-center justify-center space-x-1.5 shadow-md shadow-emerald-100 dark:shadow-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Tải Chứng Nhận Hoàn Thành</span>
                    </a>
                </div>
            @endif
        </div>

        <!-- Course Outline -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden transition">
            <div class="p-5 border-b border-slate-100 dark:border-slate-700 text-slate-900 dark:text-white">
                <span class="text-base font-extrabold">Đề cương khóa học</span>
            </div>
            
            <div class="divide-y divide-slate-100 dark:divide-slate-700 max-h-[60vh] overflow-y-auto">
                @foreach($course->modules as $modIndex => $module)
                    <div class="p-4 space-y-3 bg-slate-50/50 dark:bg-slate-800/50">
                        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider flex items-center">
                            <svg class="w-4 h-4 mr-1.5 flex-shrink-0 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                            Mô-đun {{ $modIndex + 1 }}: {{ $module->title }}
                        </h3>
                        
                        <ul class="space-y-2">
                            @foreach($module->lessons as $les)
                                <li>
                                    <a href="{{ route('student.lessons.classroom', $les->id) }}" 
                                        class="flex items-start space-x-3 p-2.5 rounded-xl text-sm transition {{ $lesson && $lesson->id === $les->id ? 'bg-indigo-50 dark:bg-slate-700 text-indigo-700 dark:text-white font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50' }}">
                                        
                                        <!-- Checkbox status indicator -->
                                        <div class="mt-0.5">
                                            @if(in_array($les->id, $completedLessonIds))
                                                <span id="check-icon-{{ $les->id }}" class="text-emerald-500" title="Đã hoàn thành">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            @else
                                                <span id="check-icon-{{ $les->id }}" class="text-slate-300 dark:text-slate-600" title="Chưa học">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="10" stroke-width="2.5"></circle>
                                                    </svg>
                                                </span>
                                            @endif
                                        </div>

                                        <span class="flex-1 leading-snug">{{ $les->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

    </aside>

    <!-- Main Content Area: Video, Lesson Info, Homework -->
    <div class="flex-1 space-y-8">
        
        <!-- Mobile Header Bar -->
        <div class="lg:hidden flex items-center justify-between gap-4 pb-2">
            <div class="flex items-center space-x-3 min-w-0">
                <!-- Back Button -->
                <a href="{{ route('student.dashboard') }}" 
                   class="w-10 h-10 flex items-center justify-center bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm hover:bg-slate-50 dark:hover:bg-slate-700 transition-all text-slate-600 dark:text-slate-350">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <!-- Course Title -->
                <h2 class="text-sm font-bold text-slate-800 dark:text-slate-200 truncate">
                    {{ $course->name }}
                </h2>
            </div>
            <!-- Hamburger menu button -->
            <button @click="isSyllabusOpen = true" 
                    class="w-10 h-10 flex items-center justify-center bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm hover:bg-slate-50 dark:hover:bg-slate-700 transition-all text-slate-700 dark:text-slate-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
        
        @if(!$lesson)
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-12 text-center transition">
                <svg class="w-16 h-16 text-slate-300 dark:text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Không có bài học nào được chọn</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Vui lòng chọn bài giảng trong đề cương để bắt đầu học.</p>
            </div>
        @else
            <!-- Video Section -->
            @if($lesson->video_url)
                <style>
                    #custom-video-player:fullscreen {
                        width: 100vw !important;
                        height: 100vh !important;
                        max-width: none !important;
                        border-radius: 0 !important;
                    }
                    
                    #custom-seek-bar::-webkit-slider-thumb {
                        appearance: none;
                        -webkit-appearance: none;
                        width: 12px;
                        height: 12px;
                        border-radius: 50%;
                        background: #4f46e5;
                        cursor: pointer;
                        transition: transform 0.1s;
                    }
                    #custom-seek-bar::-webkit-slider-thumb:hover {
                        transform: scale(1.3);
                    }
                    
                    #custom-volume-slider::-webkit-slider-thumb {
                        appearance: none;
                        -webkit-appearance: none;
                        width: 10px;
                        height: 10px;
                        border-radius: 50%;
                        background: white;
                        cursor: pointer;
                    }
                    
                    #custom-seek-bar:focus, #custom-volume-slider:focus {
                        outline: none;
                    }
                </style>

                <div id="custom-video-player" class="bg-slate-950 rounded-2xl overflow-hidden shadow-xl shadow-slate-200/50 dark:shadow-none relative aspect-video group select-none">
                    <!-- YouTube Player Iframe (interactivity blocked via pointer-events-none and scale to crop margins) -->
                    <div id="yt-player" class="w-full h-[108%] pointer-events-none scale-[1.09] absolute -top-[4%] left-0"></div>
                    
                    <!-- Click to Play/Pause Overlay -->
                    <div id="video-click-overlay" class="absolute inset-0 z-10 cursor-pointer"></div>

                    <!-- Loading/Buffering Indicator -->
                    <div id="video-loader" class="absolute inset-0 flex items-center justify-center bg-black/60 z-15 hidden">
                        <svg class="animate-spin h-10 w-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>

                    <!-- Custom Poster/Thumbnail image -->
                    <div id="video-poster" class="absolute inset-0 z-20 bg-cover bg-center flex items-center justify-center cursor-pointer transition-all duration-500" 
                         style="background-image: url('{{ $course->thumbnail ? (\Illuminate\Support\Str::startsWith($course->thumbnail, ['http', '/']) ? $course->thumbnail : asset('storage/' . $course->thumbnail)) : asset('images/rehab_hero_banner.png') }}')">
                        <div class="absolute inset-0 bg-black/40"></div>
                        <div class="relative w-20 h-20 flex items-center justify-center rounded-full bg-indigo-650 hover:bg-indigo-700 text-white hover:scale-110 transition duration-300 shadow-xl shadow-indigo-500/30">
                            <svg class="w-10 h-10 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Custom Control Bar -->
                    <div id="video-controls-bar" class="absolute bottom-0 left-0 right-0 z-30 p-4 bg-gradient-to-t from-black/95 via-black/80 to-transparent translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 flex flex-col space-y-3 pointer-events-auto">
                        <!-- Progress Bar / Timeline slider -->
                        <div class="relative flex items-center group/timeline h-2">
                            <div class="absolute left-0 right-0 h-1 bg-white/20 rounded-full overflow-hidden">
                                <div id="custom-progress-filled" class="h-full bg-indigo-500 w-0 rounded-full relative">
                                    <!-- Handler -->
                                    <div class="absolute right-0 top-1/2 -translate-y-1/2 w-3 h-3 bg-white border-2 border-indigo-500 rounded-full scale-0 group-hover/timeline:scale-100 transition-transform"></div>
                                </div>
                            </div>
                            <input id="custom-seek-bar" type="range" min="0" max="100" value="0" step="0.1" 
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        </div>

                        <!-- Row of control buttons -->
                        <div class="flex items-center justify-between text-white">
                            <div class="flex items-center space-x-4">
                                <!-- Play / Pause Button -->
                                <button type="button" id="custom-btn-play" class="hover:text-indigo-400 transition transform hover:scale-105 active:scale-95">
                                    <svg id="custom-play-svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    <svg id="custom-pause-svg" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                </button>

                                <!-- Time Display -->
                                <span class="text-xs font-semibold tabular-nums text-slate-300">
                                    <span id="custom-time-current">0:00</span>
                                    <span class="mx-1 text-slate-500">/</span>
                                    <span id="custom-time-duration">0:00</span>
                                </span>
                            </div>

                            <div class="flex items-center space-x-4">
                                <!-- Mute/Volume -->
                                <div class="flex items-center space-x-2 group/volume">
                                    <button type="button" id="custom-btn-mute" class="hover:text-indigo-400 transition">
                                        <svg id="custom-volume-up-svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
                                        <svg id="custom-volume-mute-svg" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.21.05-.42.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.03c1.37-.31 2.6-.98 3.6-1.87L19.73 21 21 19.73 4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
                                    </button>
                                    <input id="custom-volume-slider" type="range" min="0" max="100" value="100" 
                                           class="w-0 group-hover/volume:w-16 h-1 bg-white/20 rounded-full appearance-none cursor-pointer accent-indigo-500 focus:outline-none transition-all duration-300">
                                </div>

                                <!-- Speed selector -->
                                <div class="relative">
                                    <button type="button" id="custom-btn-speed" class="text-xs font-bold px-2 py-1 bg-white/10 hover:bg-white/20 rounded transition">1.0x</button>
                                    <div id="custom-speed-menu" class="absolute bottom-full right-0 mb-2 bg-slate-900 border border-slate-700 rounded-xl py-1 shadow-lg text-slate-200 text-xs hidden flex-col w-20">
                                        <button type="button" class="speed-opt py-1.5 px-3 hover:bg-slate-800 text-left" data-speed="0.5">0.5x</button>
                                        <button type="button" class="speed-opt py-1.5 px-3 hover:bg-slate-800 text-left font-bold" data-speed="1">1.0x</button>
                                        <button type="button" class="speed-opt py-1.5 px-3 hover:bg-slate-800 text-left" data-speed="1.25">1.25x</button>
                                        <button type="button" class="speed-opt py-1.5 px-3 hover:bg-slate-800 text-left" data-speed="1.5">1.5x</button>
                                        <button type="button" class="speed-opt py-1.5 px-3 hover:bg-slate-800 text-left" data-speed="2">2.0x</button>
                                    </div>
                                </div>

                                <!-- Fullscreen Button -->
                                <button type="button" id="custom-btn-fullscreen" class="hover:text-indigo-400 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0-4l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Lesson Details Box -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 sm:p-8 space-y-6 transition">
                
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 pb-6 border-b border-slate-100 dark:border-slate-700">
                    <div class="space-y-1">
                        <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">{{ $lesson->module->title }}</span>
                        <h1 class="text-2xl font-extrabold text-slate-950 dark:text-white leading-tight tracking-tight">{{ $lesson->title }}</h1>
                    </div>

                    <!-- Ajax Complete Button -->
                    <div>
                        <button id="btn-complete-lesson" 
                            @if($isCurrentLessonCompleted) disabled @endif
                            onclick="markAsCompleted({{ $lesson->id }})" 
                            class="px-5 py-2.5 rounded-xl font-bold text-sm shadow-md hover:shadow-lg dark:shadow-none transition flex items-center space-x-2 {{ $isCurrentLessonCompleted ? 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/50 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700 text-white hover:-translate-y-0.5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span id="btn-complete-text">{{ $isCurrentLessonCompleted ? 'Đã hoàn thành' : 'Đánh dấu hoàn thành' }}</span>
                        </button>
                    </div>
                </div>

                <!-- Content text/resources -->
                <div class="space-y-4">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Nội dung bài học</h3>
                    <div class="prose dark:prose-invert text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-none">
                        {!! nl2br(e($lesson->content)) !!}
                    </div>
                </div>

                <!-- Attachment resource -->
                @if($lesson->attachment_path)
                    <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl flex items-center justify-between border border-slate-100 dark:border-slate-800">
                        <div class="flex items-center space-x-3 text-slate-700 dark:text-slate-300">
                            <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="text-sm font-semibold">Tài liệu đính kèm bài giảng</span>
                        </div>
                        <a href="{{ asset('storage/' . $lesson->attachment_path) }}" download 
                            class="px-4 py-1.5 bg-indigo-650 hover:bg-indigo-700 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-900 dark:text-white hover:text-white rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-600 transition">
                            Tải tài liệu
                        </a>
                    </div>
                @endif

            </div>

            <!-- Homework Section -->
            @if($lesson->homework_requirement)
                <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 sm:p-8 space-y-6 transition">
                    
                    <div class="pb-4 border-b border-slate-100 dark:border-slate-700">
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                            Bài tập thực hành
                        </h2>
                    </div>

                    <!-- Homework Requirement -->
                    <div class="p-4 bg-indigo-50/50 dark:bg-indigo-950/20 border border-indigo-100 dark:border-indigo-900/50 rounded-2xl text-sm text-indigo-950 dark:text-indigo-300 leading-relaxed">
                        <h4 class="font-bold mb-2">Yêu cầu bài tập:</h4>
                        {!! nl2br(e($lesson->homework_requirement)) !!}
                    </div>

                    <!-- Submission Status -->
                    @if($currentHomeworkSubmission)
                        <div class="p-4 rounded-2xl border text-sm space-y-3 {{ $currentHomeworkSubmission->status === 'approved' ? 'bg-emerald-50 dark:bg-emerald-950/20 border-emerald-100 dark:border-emerald-900/30' : ($currentHomeworkSubmission->status === 'rejected' ? 'bg-rose-50 dark:bg-rose-950/20 border-rose-100 dark:border-rose-900/30' : 'bg-amber-50 dark:bg-amber-950/20 border-amber-100 dark:border-amber-900/30') }}">
                            <div class="flex justify-between items-center font-bold">
                                <span class="text-slate-600 dark:text-slate-400">Trạng thái nộp bài tập</span>
                                @if($currentHomeworkSubmission->status === 'approved')
                                    <span class="text-emerald-600 dark:text-emerald-400">Đạt yêu cầu (Approved)</span>
                                @elseif($currentHomeworkSubmission->status === 'rejected')
                                    <span class="text-rose-600 dark:text-rose-400">Cần làm lại (Rejected)</span>
                                @else
                                    <span class="text-amber-600 dark:text-amber-400">Chờ duyệt (Pending)</span>
                                @endif
                            </div>
                            
                            @if($currentHomeworkSubmission->solution_text)
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    <h5 class="font-bold mb-1">Lời giải đã nộp:</h5>
                                    <p class="italic leading-normal">{{ $currentHomeworkSubmission->solution_text }}</p>
                                </div>
                            @endif

                            @if($currentHomeworkSubmission->attachment_path)
                                <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center space-x-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                    </svg>
                                    <a href="{{ asset('storage/' . $currentHomeworkSubmission->attachment_path) }}" class="underline hover:text-indigo-600 transition" target="_blank">File bài nộp đính kèm</a>
                                </div>
                            @endif

                            @if($currentHomeworkSubmission->feedback)
                                <div class="mt-2 pt-2 border-t border-slate-200/50 dark:border-slate-700/50 text-xs text-slate-700 dark:text-slate-300">
                                    <h5 class="font-bold text-slate-900 dark:text-white mb-1">Phản hồi từ huấn luyện viên:</h5>
                                    <p class="leading-relaxed bg-white/40 dark:bg-black/20 p-2.5 rounded-xl mt-1">{{ $currentHomeworkSubmission->feedback }}</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Homework Submission Form -->
                    @if(!$currentHomeworkSubmission || $currentHomeworkSubmission->status === 'rejected')
                        <form action="{{ route('student.lessons.homework', $lesson->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label for="solution_text" class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                    {{ $currentHomeworkSubmission ? 'Nộp lại bài làm (Nhập văn bản / dán link Driver)' : 'Nội dung bài làm (Nhập văn bản / dán link Driver)' }}
                                </label>
                                <textarea name="solution_text" id="solution_text" rows="4" required placeholder="Nhập câu trả lời hoặc dán link Google Drive chia sẻ bài tập của bạn tại đây..."
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 transition placeholder:text-slate-400 dark:placeholder:text-slate-600"></textarea>
                            </div>

                            <div>
                                <label for="attachment" class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Đính kèm file (PDF, DOC, ZIP, PNG, JPG... tối đa 10MB)</label>
                                <input type="file" name="attachment" id="attachment" 
                                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 dark:file:bg-slate-700 file:text-slate-700 dark:file:text-slate-200 hover:file:bg-indigo-550 transition">
                            </div>

                            <button type="submit" 
                                class="py-2.5 px-6 bg-slate-900 hover:bg-indigo-600 dark:bg-slate-700 dark:hover:bg-indigo-600 text-white font-bold rounded-xl shadow transition duration-200">
                                {{ $currentHomeworkSubmission ? 'Nộp lại bài làm' : 'Nộp bài tập' }}
                            </button>
                        </form>
                    @endif

                </div>
            @endif

            <!-- Q&A / Discussion Section -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 sm:p-8 space-y-6 transition">
                <div class="pb-4 border-b border-slate-100 dark:border-slate-700">
                    <h2 class="text-lg font-extrabold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        Thảo luận & Hỏi đáp bài học
                    </h2>
                </div>

                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/30">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Comments List -->
                <div class="space-y-6 max-h-[500px] overflow-y-auto pr-2">
                    @forelse($comments as $comment)
                        <div class="space-y-4">
                            <!-- Parent Comment -->
                            <div class="flex items-start space-x-3 bg-slate-50 dark:bg-slate-900/40 p-4 rounded-2xl border border-slate-100 dark:border-slate-800">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm {{ $comment->isInstructor() ? 'bg-indigo-600 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200' }}">
                                    {{ substr($comment->author_name, 0, 1) }}
                                </div>
                                <div class="flex-1 space-y-1">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $comment->author_name }}</span>
                                            @if($comment->isInstructor())
                                                <span class="px-2 py-0.5 text-[10px] font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-400 rounded-full uppercase">Giảng viên</span>
                                            @else
                                                <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 rounded-full uppercase">Học viên</span>
                                            @endif
                                        </div>
                                        <span class="text-xs text-slate-400 dark:text-slate-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $comment->content }}</p>
                                    
                                    <!-- Reply trigger -->
                                    <div class="pt-2 flex items-center space-x-3">
                                        <button onclick="toggleReplyForm({{ $comment->id }})" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 transition">
                                            Trả lời
                                        </button>
                                        
                                        @if(auth()->check() && auth()->user()->hasPermission('courses'))
                                            <form action="{{ route('admin.lessons.comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bình luận này?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-bold text-rose-600 dark:text-rose-450 hover:text-rose-700 transition">
                                                    Xóa
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Indented Replies -->
                            @if($comment->replies->count() > 0)
                                <div class="pl-8 sm:pl-12 space-y-4 border-l border-slate-100 dark:border-slate-800">
                                    @foreach($comment->replies as $reply)
                                        <div class="flex items-start space-x-3 bg-slate-50/50 dark:bg-slate-900/20 p-3.5 rounded-2xl border border-slate-100/50 dark:border-slate-800/50">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs {{ $reply->isInstructor() ? 'bg-indigo-600 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200' }}">
                                                {{ substr($reply->author_name, 0, 1) }}
                                            </div>
                                            <div class="flex-1 space-y-1">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center space-x-2">
                                                        <span class="text-xs font-bold text-slate-900 dark:text-white">{{ $reply->author_name }}</span>
                                                        @if($reply->isInstructor())
                                                            <span class="px-1.5 py-0.5 text-[8px] font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-400 rounded-full uppercase">Giảng viên</span>
                                                        @else
                                                            <span class="px-1.5 py-0.5 text-[8px] font-bold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 rounded-full uppercase">Học viên</span>
                                                        @endif
                                                    </div>
                                                    <div class="flex items-center space-x-3">
                                                        <span class="text-[10px] text-slate-400 dark:text-slate-500">{{ $reply->created_at->diffForHumans() }}</span>
                                                        @if(auth()->check() && auth()->user()->hasPermission('courses'))
                                                            <form action="{{ route('admin.lessons.comments.destroy', $reply->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa phản hồi này?')" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-[10px] font-bold text-rose-600 dark:text-rose-450 hover:text-rose-700 transition">
                                                                    Xóa
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                                <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">{{ $reply->content }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Hidden Reply Form (Supports student comment, or admin comment based on who is logged in) -->
                            <div id="reply-form-{{ $comment->id }}" class="pl-8 sm:pl-12 hidden">
                                @if(auth()->check())
                                    <!-- Admin Reply Form -->
                                    <form action="{{ route('admin.lessons.comments.store', $lesson->id) }}" method="POST" class="space-y-3">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                        <textarea name="content" rows="2" required placeholder="Viết phản hồi với tư cách Giảng viên..."
                                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 transition placeholder:text-slate-400 dark:placeholder:text-slate-600"></textarea>
                                        <div class="flex justify-end space-x-2">
                                            <button type="button" onclick="toggleReplyForm({{ $comment->id }})" class="px-3 py-1.5 border border-slate-250 dark:border-slate-700 text-slate-500 dark:text-slate-455 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl text-xs font-bold transition">Hủy</button>
                                            <button type="submit" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow transition">Trả lời với tư cách Giảng viên</button>
                                        </div>
                                    </form>
                                @else
                                    <!-- Student Reply Form -->
                                    <form action="{{ route('student.lessons.comments', $lesson->id) }}" method="POST" class="space-y-3">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                        <textarea name="content" rows="2" required placeholder="Nhập phản hồi của bạn..."
                                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 transition placeholder:text-slate-400 dark:placeholder:text-slate-600"></textarea>
                                        <div class="flex justify-end space-x-2">
                                            <button type="button" onclick="toggleReplyForm({{ $comment->id }})" class="px-3 py-1.5 border border-slate-250 dark:border-slate-700 text-slate-500 dark:text-slate-455 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl text-xs font-bold transition">Hủy</button>
                                            <button type="submit" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow transition">Gửi phản hồi</button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 dark:text-slate-500 text-sm">
                            Chưa có thảo luận nào cho bài học này. Hãy đặt câu hỏi đầu tiên!
                        </div>
                    @endforelse
                </div>

                <!-- Main Comment Form -->
                <div class="pt-4 border-t border-slate-100 dark:border-slate-700">
                    <form action="{{ route('student.lessons.comments', $lesson->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="comment_content" class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Đặt câu hỏi hoặc thảo luận bài học</label>
                            <textarea name="content" id="comment_content" rows="3" required placeholder="Viết câu hỏi hoặc chia sẻ cảm nghĩ của bạn tại đây..."
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 transition placeholder:text-slate-400 dark:placeholder:text-slate-600"></textarea>
                        </div>
                        <button type="submit" class="py-2.5 px-6 bg-slate-900 hover:bg-indigo-600 dark:bg-slate-700 dark:hover:bg-indigo-600 text-white font-bold rounded-xl shadow transition duration-200">
                            Gửi thảo luận
                        </button>
                    </form>
                </div>
            </div>

        @endif

    </div>
</div>
@endsection

@push('scripts')
<script>
    // Youtube URL parser
    function getYouTubeId(url) {
        if (!url) return null;
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : null;
    }

    let ytPlayer = null;
    let progressInterval = null;

    document.addEventListener('DOMContentLoaded', function() {
        const videoUrl = "{{ ($lesson && $lesson->video_url) ? $lesson->video_url : '' }}";
        const videoId = getYouTubeId(videoUrl);
        
        if (videoId) {
            // Load YouTube Iframe Player API dynamically
            if (!window.YT) {
                const tag = document.createElement('script');
                tag.src = "https://www.youtube.com/iframe_api";
                const firstScriptTag = document.getElementsByTagName('script')[0];
                firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
            }
            
            window.onYouTubeIframeAPIReady = function() {
                ytPlayer = new YT.Player('yt-player', {
                    videoId: videoId,
                    playerVars: {
                        'controls': 0,          // Hide native controls
                        'disablekb': 1,         // Disable keyboard controls
                        'rel': 0,               // Hide related videos
                        'showinfo': 0,          // Hide title
                        'modestbranding': 1,    // Hide YT logo
                        'iv_load_policy': 3,    // Hide annotations
                        'fs': 0,                // Hide native fullscreen
                        'playsinline': 1,       // Inline playback on mobile
                        'wmode': 'opaque'
                    },
                    events: {
                        'onReady': onPlayerReady,
                        'onStateChange': onPlayerStateChange
                    }
                });
            };

            // If API already loaded
            if (window.YT && window.YT.Player) {
                window.onYouTubeIframeAPIReady();
            }
        }
    });

    function onPlayerReady(event) {
        const player = event.target;
        
        const poster = document.getElementById('video-poster');
        const playBtn = document.getElementById('custom-btn-play');
        const playSvg = document.getElementById('custom-play-svg');
        const pauseSvg = document.getElementById('custom-pause-svg');
        const clickOverlay = document.getElementById('video-click-overlay');
        const seekBar = document.getElementById('custom-seek-bar');
        const muteBtn = document.getElementById('custom-btn-mute');
        const volSlider = document.getElementById('custom-volume-slider');
        const volUpSvg = document.getElementById('custom-volume-up-svg');
        const volMuteSvg = document.getElementById('custom-volume-mute-svg');
        const fullscreenBtn = document.getElementById('custom-btn-fullscreen');
        const speedBtn = document.getElementById('custom-btn-speed');
        const speedMenu = document.getElementById('custom-speed-menu');
        const videoPlayerContainer = document.getElementById('custom-video-player');
        const timeDuration = document.getElementById('custom-time-duration');

        // Set duration
        timeDuration.innerText = formatTime(player.getDuration());

        function togglePlay() {
            const state = player.getPlayerState();
            if (state === YT.PlayerState.PLAYING) {
                player.pauseVideo();
            } else {
                poster.classList.add('opacity-0', 'pointer-events-none');
                player.playVideo();
            }
        }

        poster.addEventListener('click', togglePlay);
        clickOverlay.addEventListener('click', togglePlay);
        playBtn.addEventListener('click', togglePlay);

        // Prevent right-click context menu on overlay & poster to hide YTB context
        clickOverlay.addEventListener('contextmenu', e => e.preventDefault());
        poster.addEventListener('contextmenu', e => e.preventDefault());

        // Mute / Unmute
        muteBtn.addEventListener('click', function() {
            if (player.isMuted()) {
                player.unMute();
                volSlider.value = player.getVolume();
                volUpSvg.classList.remove('hidden');
                volMuteSvg.classList.add('hidden');
            } else {
                player.mute();
                volSlider.value = 0;
                volUpSvg.classList.add('hidden');
                volMuteSvg.classList.remove('hidden');
            }
        });

        // Volume control
        volSlider.addEventListener('input', function() {
            const val = parseInt(volSlider.value);
            player.setVolume(val);
            if (val === 0) {
                player.mute();
                volUpSvg.classList.add('hidden');
                volMuteSvg.classList.remove('hidden');
            } else {
                player.unMute();
                volUpSvg.classList.remove('hidden');
                volMuteSvg.classList.add('hidden');
            }
        });

        // Seeking
        seekBar.addEventListener('input', function() {
            const duration = player.getDuration();
            const seekToTime = (seekBar.value / 100) * duration;
            player.seekTo(seekToTime, true);
        });

        // Speed Menu Toggle
        speedBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            speedMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', () => speedMenu.classList.add('hidden'));

        const speedOpts = document.querySelectorAll('.speed-opt');
        speedOpts.forEach(opt => {
            opt.addEventListener('click', function() {
                const speed = parseFloat(this.getAttribute('data-speed'));
                player.setPlaybackRate(speed);
                speedBtn.innerText = speed + 'x';
                speedOpts.forEach(o => o.classList.remove('font-bold'));
                this.classList.add('font-bold');
            });
        });

        // Fullscreen Toggle
        fullscreenBtn.addEventListener('click', function() {
            if (!document.fullscreenElement) {
                if (videoPlayerContainer.requestFullscreen) {
                    videoPlayerContainer.requestFullscreen();
                } else if (videoPlayerContainer.webkitRequestFullscreen) {
                    videoPlayerContainer.webkitRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        });

        document.addEventListener('fullscreenchange', handleFullscreenChange);
        document.addEventListener('webkitfullscreenchange', handleFullscreenChange);

        function handleFullscreenChange() {
            if (document.fullscreenElement === videoPlayerContainer) {
                videoPlayerContainer.classList.add('rounded-none');
            } else {
                videoPlayerContainer.classList.remove('rounded-none');
            }
        }
    }

    function onPlayerStateChange(event) {
        const state = event.data;
        const playSvg = document.getElementById('custom-play-svg');
        const pauseSvg = document.getElementById('custom-pause-svg');
        const poster = document.getElementById('video-poster');
        const loader = document.getElementById('video-loader');

        if (state === YT.PlayerState.PLAYING) {
            playSvg.classList.add('hidden');
            pauseSvg.classList.remove('hidden');
            poster.classList.add('opacity-0', 'pointer-events-none');
            loader.classList.add('hidden');
            startProgressTracker();
        } else if (state === YT.PlayerState.PAUSED || state === YT.PlayerState.ENDED) {
            playSvg.classList.remove('hidden');
            pauseSvg.classList.add('hidden');
            loader.classList.add('hidden');
            stopProgressTracker();
        } else if (state === YT.PlayerState.BUFFERING) {
            loader.classList.remove('hidden');
        } else {
            loader.classList.add('hidden');
        }
    }

    function startProgressTracker() {
        if (progressInterval) clearInterval(progressInterval);
        progressInterval = setInterval(() => {
            if (!ytPlayer || !ytPlayer.getCurrentTime) return;
            const current = ytPlayer.getCurrentTime();
            const duration = ytPlayer.getDuration();
            if (duration > 0) {
                const percent = (current / duration) * 100;
                document.getElementById('custom-progress-filled').style.width = `${percent}%`;
                document.getElementById('custom-seek-bar').value = percent;
                document.getElementById('custom-time-current').innerText = formatTime(current);
                document.getElementById('custom-time-duration').innerText = formatTime(duration);
            }
        }, 300);
    }

    function stopProgressTracker() {
        if (progressInterval) {
            clearInterval(progressInterval);
            progressInterval = null;
        }
    }

    function formatTime(seconds) {
        if (isNaN(seconds) || seconds === undefined) return "0:00";
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
    }


    // Ajax complete lesson function
    function markAsCompleted(lessonId) {
        const btn = document.getElementById('btn-complete-lesson');
        const text = document.getElementById('btn-complete-text');
        
        btn.disabled = true;
        text.innerText = 'Đang ghi nhận...';

        fetch(`/student/lessons/${lessonId}/complete`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Change button style
                btn.className = "px-5 py-2.5 rounded-xl font-bold text-sm shadow-md hover:shadow-lg dark:shadow-none transition flex items-center space-x-2 bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/50 cursor-not-allowed";
                text.innerText = 'Đã hoàn thành';

                // Update checked icon in sidebar
                const icon = document.getElementById(`check-icon-${lessonId}`);
                if (icon) {
                    icon.className = "text-emerald-500";
                    icon.innerHTML = `<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>`;
                }

                // Update general progress
                document.getElementById('lms-progress-text').innerText = `${data.progress_percent}%`;
                document.getElementById('lms-progress-bar').style.width = `${data.progress_percent}%`;

                // If progress reaches 100% and certificate badge isn't shown yet, add it
                if (data.progress_percent === 100 && !document.getElementById('certificate-badge')) {
                    const progressBox = document.getElementById('lms-progress-bar').closest('.bg-white');
                    const badgeContainer = document.createElement('div');
                    badgeContainer.id = 'certificate-badge';
                    badgeContainer.className = 'mt-2 pt-2 border-t border-slate-100 dark:border-slate-700';
                    badgeContainer.innerHTML = `
                        <a href="/student/courses/{{ $course->id }}/certificate" 
                            class="w-full py-2 px-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-center text-xs font-bold transition flex items-center justify-center space-x-1.5 shadow-md shadow-emerald-100 dark:shadow-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Tải Chứng Nhận Hoàn Thành</span>
                        </a>`;
                    progressBox.appendChild(badgeContainer);
                    
                    // Show modal congratulation
                    alert('Chúc mừng! Bạn đã hoàn thành 100% khóa học và nhận được Chứng nhận tốt nghiệp!');
                }
            } else {
                alert('Không thể cập nhật tiến độ học tập. Vui lòng tải lại trang.');
                btn.disabled = false;
                text.innerText = 'Đánh dấu hoàn thành';
            }
        })
        .catch(err => {
            console.error(err);
            alert('Lỗi kết nối hệ thống. Vui lòng tải lại trang.');
            btn.disabled = false;
            text.innerText = 'Đánh dấu hoàn thành';
        });
    }

    function toggleReplyForm(commentId) {
        const form = document.getElementById(`reply-form-${commentId}`);
        if (form) {
            form.classList.toggle('hidden');
        }
    }
</script>
@endpush
