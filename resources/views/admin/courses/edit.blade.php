@extends('layouts.app', ['title' => 'Course Builder: ' . $course->name])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between" x-data="{ activeTab: 'basics' }">
        <x-common.page-breadcrumb pageTitle="Quản lý khóa học / Course Builder" />
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.courses.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700 transition duration-200 shadow-sm">
                Quay lại danh sách
            </a>
            <button type="submit" form="course-builder-form" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-white rounded-lg bg-brand-500 hover:bg-brand-600 transition duration-200 shadow-md shadow-brand-500/10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2v-9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                </svg>
                Lưu thay đổi
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 mb-6 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl dark:bg-red-500/15 dark:text-red-500 dark:border-red-500/20">
            <p class="font-bold">Đã xảy ra lỗi nhập liệu. Vui lòng kiểm tra lại:</p>
            <ul class="list-disc pl-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Builder Container -->
    <div x-data="{
        activeTab: 'basics',
        name: '{{ old('name', $course->name) }}',
        slug: '{{ old('slug', $course->slug) }}',
        options: {{ json_encode(old('options', $course->options->toArray())) }},
        modules: {{ json_encode($course->modules) }}.map(m => ({ ...m, is_collapsed: false, lessons: m.lessons || [] })),
        curriculumKey: 0,
        
        // Modal / Popup state
        showModuleModal: false,
        newModuleTitle: '',
        showEditModuleModal: false,
        activeModuleForEdit: null,
        editModuleTitle: '',
        showLessonModal: false,
        activeModuleForLesson: null,
        newLessonTitle: '',
        newLessonVideo: '',
        newLessonContent: '',
        newLessonHomework: '',

        // Edit Lesson State
        showEditLessonModal: false,
        activeLessonForEdit: null,
        editLessonTitle: '',
        editLessonVideo: '',
        editLessonContent: '',
        editLessonHomework: '',
        
        generateSlug() {
            this.slug = this.name
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[đĐ]/g, 'd')
                .replace(/([^a-z0-9\s-]|_)+/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        },
        addOption() {
            this.options.push({
                id: '',
                name: '',
                price: '',
                sale_price: '',
                description: '',
                status: 'active'
            });
        },
        removeOption(index) {
            this.options.splice(index, 1);
        },
        
        // Curriculum AJAX actions
        async createModule() {
            if (!this.newModuleTitle.trim()) return;
            try {
                const response = await fetch(`/admin/courses/{{ $course->id }}/modules`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ title: this.newModuleTitle })
                });
                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        data.module.lessons = [];
                        data.module.is_collapsed = false;
                        this.modules.push(data.module);
                        this.newModuleTitle = '';
                        this.showModuleModal = false;
                    }
                }
            } catch (e) {
                console.error(e);
            }
        },
        openEditModuleModal(module) {
            this.activeModuleForEdit = module;
            this.editModuleTitle = module.title;
            this.showEditModuleModal = true;
        },
        async updateModule() {
            if (!this.editModuleTitle.trim() || !this.activeModuleForEdit) return;
            try {
                const response = await fetch(`/admin/course-modules/${this.activeModuleForEdit.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ title: this.editModuleTitle })
                });
                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        this.activeModuleForEdit.title = data.module.title;
                        this.showEditModuleModal = false;
                    }
                }
            } catch (e) {
                console.error(e);
            }
        },
        async saveModulesOrder(moduleIds) {
            try {
                await fetch(`/admin/courses/{{ $course->id }}/modules/reorder`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ module_ids: moduleIds })
                });
            } catch (e) {
                console.error(e);
            }
        },
        async saveLessonsOrder() {
            const structure = this.modules.map(m => ({
                module_id: m.id,
                lesson_ids: (m.lessons || []).map(l => l.id)
            }));
            try {
                await fetch(`/admin/courses/{{ $course->id }}/lessons/reorder`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ structure })
                });
            } catch (e) {
                console.error(e);
            }
        },
        initModulesSortable(el) {
            if (typeof Sortable === 'undefined') return;
            let originalNextSibling = null;
            new Sortable(el, {
                handle: '.drag-handle-module',
                animation: 150,
                ghostClass: 'ghost-class',
                onStart: (evt) => {
                    originalNextSibling = evt.item.nextSibling;
                },
                onEnd: (evt) => {
                    const movedId = parseInt(evt.item.getAttribute('data-module-id'));
                    if (!movedId) return;

                    const parent = evt.from;
                    const moduleIds = Array.from(parent.querySelectorAll('.module-item'))
                                           .map(el => parseInt(el.getAttribute('data-module-id')));
                    
                    const oldIndexInArray = this.modules.findIndex(m => m.id === movedId);
                    const newIndexInArray = moduleIds.indexOf(movedId);

                    if (oldIndexInArray === -1 || newIndexInArray === -1 || oldIndexInArray === newIndexInArray) return;

                    // 1. Synchronously revert SortableJS DOM changes
                    evt.from.insertBefore(evt.item, originalNextSibling);

                    // 2. Synchronously update Alpine state
                    const reordered = [...this.modules];
                    const [moved] = reordered.splice(oldIndexInArray, 1);
                    reordered.splice(newIndexInArray, 0, moved);
                    this.modules = reordered;

                    this.saveModulesOrder(this.modules.map(m => m.id));
                }
            });
        },
        initLessonsSortable(el, module) {
            if (typeof Sortable === 'undefined') return;
            let originalNextSibling = null;
            new Sortable(el, {
                group: 'lessons-group',
                handle: '.drag-handle-lesson',
                animation: 150,
                ghostClass: 'ghost-class',
                onStart: (evt) => {
                    originalNextSibling = evt.item.nextSibling;
                },
                onEnd: (evt) => {
                    const fromModuleId = parseInt(evt.from.getAttribute('data-module-id'));
                    const toModuleId = parseInt(evt.to.getAttribute('data-module-id'));
                    const movedLessonId = parseInt(evt.item.getAttribute('data-lesson-id'));

                    if (!fromModuleId || !toModuleId || !movedLessonId) return;

                    const lessonIdsInTarget = Array.from(evt.to.querySelectorAll('.lesson-item'))
                                                   .map(el => parseInt(el.getAttribute('data-lesson-id')));
                    const newIndexInArray = lessonIdsInTarget.indexOf(movedLessonId);

                    const fromModule = this.modules.find(m => m.id === fromModuleId);
                    const toModule = this.modules.find(m => m.id === toModuleId);
                    
                    if (!fromModule || !toModule) return;

                    const oldIndexInArray = fromModule.lessons.findIndex(l => l.id === movedLessonId);
                    if (oldIndexInArray === -1 || newIndexInArray === -1) return;

                    const lesson = fromModule.lessons[oldIndexInArray];
                    if (!lesson) return;

                    // 1. Synchronously revert SortableJS DOM changes
                    evt.from.insertBefore(evt.item, originalNextSibling);

                    // 2. Synchronously update Alpine state
                    if (fromModuleId === toModuleId) {
                        if (oldIndexInArray === newIndexInArray) return;
                        const reordered = [...fromModule.lessons];
                        const [moved] = reordered.splice(oldIndexInArray, 1);
                        reordered.splice(newIndexInArray, 0, moved);
                        fromModule.lessons = reordered;
                    } else {
                        fromModule.lessons.splice(oldIndexInArray, 1);
                        if (!toModule.lessons) toModule.lessons = [];
                        toModule.lessons.splice(newIndexInArray, 0, lesson);
                        lesson.module_id = toModuleId;
                    }

                    this.saveLessonsOrder();
                }
            });
        },
        async deleteModule(moduleId, index) {
            if (!confirm('Bạn có chắc chắn muốn xóa chương mục này cùng toàn bộ bài học bên trong?')) return;
            try {
                const response = await fetch(`/admin/course-modules/${moduleId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                if (response.ok) {
                    this.modules.splice(index, 1);
                }
            } catch (e) {
                console.error(e);
            }
        },
        openLessonModal(module) {
            this.activeModuleForLesson = module;
            this.newLessonTitle = '';
            this.newLessonVideo = '';
            this.newLessonContent = '';
            this.newLessonHomework = '';
            const fileInput = document.getElementById('new_lesson_attachment');
            if (fileInput) fileInput.value = '';
            this.showLessonModal = true;
        },
        async createLesson() {
            if (!this.newLessonTitle.trim() || !this.activeModuleForLesson) return;
            try {
                const formData = new FormData();
                formData.append('title', this.newLessonTitle);
                formData.append('video_url', this.newLessonVideo);
                formData.append('content', this.newLessonContent);
                formData.append('homework_requirement', this.newLessonHomework);
                
                const fileInput = document.getElementById('new_lesson_attachment');
                if (fileInput && fileInput.files[0]) {
                    formData.append('attachment', fileInput.files[0]);
                }

                const response = await fetch(`/admin/course-modules/${this.activeModuleForLesson.id}/lessons`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });
                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        if (!this.activeModuleForLesson.lessons) {
                            this.activeModuleForLesson.lessons = [];
                        }
                        this.activeModuleForLesson.lessons.push(data.lesson);
                        this.newLessonTitle = '';
                        this.newLessonVideo = '';
                        this.newLessonContent = '';
                        this.newLessonHomework = '';
                        if (fileInput) fileInput.value = '';
                        this.showLessonModal = false;
                    }
                }
            } catch (e) {
                console.error(e);
            }
        },
        openEditLessonModal(module, lesson) {
            this.activeModuleForLesson = module;
            this.activeLessonForEdit = lesson;
            this.editLessonTitle = lesson.title;
            this.editLessonVideo = lesson.video_url || '';
            this.editLessonContent = lesson.content || '';
            this.editLessonHomework = lesson.homework_requirement || '';
            const fileInput = document.getElementById('edit_lesson_attachment');
            if (fileInput) fileInput.value = '';
            this.showEditLessonModal = true;
        },
        async updateLesson() {
            if (!this.editLessonTitle.trim() || !this.activeLessonForEdit) return;
            try {
                const formData = new FormData();
                formData.append('_method', 'PUT');
                formData.append('title', this.editLessonTitle);
                formData.append('video_url', this.editLessonVideo);
                formData.append('content', this.editLessonContent);
                formData.append('homework_requirement', this.editLessonHomework);
                
                const fileInput = document.getElementById('edit_lesson_attachment');
                if (fileInput && fileInput.files[0]) {
                    formData.append('attachment', fileInput.files[0]);
                }

                const response = await fetch(`/admin/course-lessons/${this.activeLessonForEdit.id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });
                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        const lessons = this.activeModuleForLesson.lessons;
                        const idx = lessons.findIndex(l => l.id === this.activeLessonForEdit.id);
                        if (idx !== -1) {
                            lessons[idx] = data.lesson;
                        }
                        this.showEditLessonModal = false;
                        if (fileInput) fileInput.value = '';
                    }
                }
            } catch (e) {
                console.error(e);
            }
        },
        async deleteLesson(lessonId, module, lessonIndex) {
            if (!confirm('Bạn có chắc chắn muốn xóa bài học này?')) return;
            try {
                const response = await fetch(`/admin/course-lessons/${lessonId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                if (response.ok) {
                    module.lessons.splice(lessonIndex, 1);
                }
            } catch (e) {
                console.error(e);
            }
        }
    }">
        <!-- Tab Header Controls -->
        <div class="mb-6 border-b border-gray-200 dark:border-gray-800 bg-white dark:bg-white/[0.02] rounded-xl p-2 flex flex-wrap gap-2">
            <button type="button" @click="activeTab = 'basics'" class="px-5 py-2.5 rounded-lg text-sm font-semibold transition" :class="activeTab === 'basics' ? 'bg-brand-500 text-white shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'">
                1. BASICS (THÔNG TIN CƠ BẢN)
            </button>
            <button type="button" @click="activeTab = 'curriculum'" class="px-5 py-2.5 rounded-lg text-sm font-semibold transition" :class="activeTab === 'curriculum' ? 'bg-brand-500 text-white shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'">
                2. CURRICULUM (CHƯƠNG TRÌNH HỌC)
            </button>
            <button type="button" @click="activeTab = 'additional'" class="px-5 py-2.5 rounded-lg text-sm font-semibold transition" :class="activeTab === 'additional' ? 'bg-brand-500 text-white shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'">
                3. ADDITIONAL (CẤU HÌNH NÂNG CAO)
            </button>
        </div>

        <form id="course-builder-form" action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Left Content Pane (2 Columns) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- TAB 1: BASICS -->
                    <div x-show="activeTab === 'basics'" class="space-y-6">
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Thông tin cơ bản</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tiêu đề khóa học *</label>
                                    <input type="text" name="name" id="name" x-model="name" @input="generateSlug()" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="code" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mã khóa học *</label>
                                        <input type="text" name="code" id="code" value="{{ old('code', $course->code) }}" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                    </div>
                                    <div>
                                        <label for="slug" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Slug đường dẫn *</label>
                                        <input type="text" name="slug" id="slug" x-model="slug" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Link vào học</label>
                                    <div class="flex gap-2">
                                        <input type="text" readonly value="{{ url('/student/courses/' . $course->id) }}" class="flex-1 px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 dark:bg-gray-800 dark:border-gray-750 dark:text-gray-400 outline-none font-mono" id="copy-link-input">
                                        <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('copy-link-input').value); alert('Đã sao chép link học tập!')" class="px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 transition">
                                            Sao chép
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label for="description" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mô tả chi tiết</label>
                                    <textarea name="description" id="description" rows="6" placeholder="Mô tả nội dung chương trình học..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('description', $course->description) }}</textarea>
                                </div>

                                <div>
                                    <label for="short_description" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mô tả ngắn khóa học (Hiển thị ở Checkout)</label>
                                    <textarea name="short_description" id="short_description" rows="3" placeholder="Ví dụ: Khóa học 21 ngày rèn luyện thói quen tự học..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('short_description', $course->short_description) }}</textarea>
                                </div>

                                <div>
                                    <label for="benefits" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Quyền lợi khóa học (Dành cho trang Checkout, cách nhau bằng dấu phẩy)</label>
                                    <textarea name="benefits" id="benefits" rows="2" placeholder="Ví dụ: Tặng 2 ebook độc quyền, Zoom code 1:1, Hỗ trợ 24/7" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('benefits', $course->benefits) }}</textarea>
                                </div>

                                <div class="flex items-center gap-2 pt-2">
                                    <input type="checkbox" name="is_affiliate_enabled" id="is_affiliate_enabled" value="1" {{ old('is_affiliate_enabled', $course->is_affiliate_enabled) ? 'checked' : '' }} class="rounded text-brand-500 border-gray-350 focus:ring-brand-500">
                                    <label for="is_affiliate_enabled" class="text-sm font-medium text-gray-700 dark:text-gray-300 select-none cursor-pointer">Đặt giới thiệu Affiliate cho khóa học này</label>
                                </div>
                            </div>
                        </div>

                        <!-- Basic settings options tabs -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]" x-data="{ optionTab: 'general' }">
                            <div class="border-b border-gray-100 dark:border-gray-800 pb-3 mb-4 flex gap-4">
                                <button type="button" @click="optionTab = 'general'" class="text-sm font-semibold pb-1 border-b-2" :class="optionTab === 'general' ? 'border-brand-500 text-brand-500' : 'border-transparent text-gray-500'">
                                    General
                                </button>
                                <button type="button" @click="optionTab = 'drip'" class="text-sm font-semibold pb-1 border-b-2" :class="optionTab === 'drip' ? 'border-brand-500 text-brand-500' : 'border-transparent text-gray-500'">
                                    Content Drip
                                </button>
                            </div>

                            <div x-show="optionTab === 'general'" class="space-y-4">
                                <div>
                                    <label for="difficulty_level" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Difficulty Level (Cấp độ học)</label>
                                    <select name="difficulty_level" id="difficulty_level" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-700 dark:text-white/90">
                                        <option value="beginner" {{ old('difficulty_level', $course->difficulty_level) == 'beginner' ? 'selected' : '' }}>Sơ cấp (Beginner)</option>
                                        <option value="intermediate" {{ old('difficulty_level', $course->difficulty_level) == 'intermediate' ? 'selected' : '' }}>Trung cấp (Intermediate)</option>
                                        <option value="advanced" {{ old('difficulty_level', $course->difficulty_level) == 'advanced' ? 'selected' : '' }}>Cao cấp (Advanced)</option>
                                    </select>
                                </div>

                                <div class="flex items-center justify-between py-2 border-b border-gray-50 dark:border-gray-800">
                                    <div>
                                        <span class="block text-sm font-semibold text-gray-800 dark:text-white">Public Course</span>
                                        <span class="text-xs text-gray-505 dark:text-gray-400">Khóa học mở rộng tự do, học viên có thể xem nội dung mà không cần ghi danh</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_public" value="1" {{ old('is_public', $course->is_public) ? 'checked' : '' }} class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-brand-500"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between py-2">
                                    <div>
                                        <span class="block text-sm font-semibold text-gray-800 dark:text-white">Q&A (Hỏi & Đáp)</span>
                                        <span class="text-xs text-gray-505 dark:text-gray-400">Cho phép trao đổi hỏi đáp trong khu vực học tập của học viên</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="allow_qa" value="1" {{ old('allow_qa', $course->allow_qa) ? 'checked' : '' }} class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-brand-500"></div>
                                    </label>
                                </div>
                            </div>

                            <div x-show="optionTab === 'drip'" class="text-sm text-gray-500 dark:text-gray-400 py-4">
                                Tính năng khóa thời gian bài giảng (Content Drip) hiện chưa được bật cho phân loại khóa học này.
                            </div>
                        </div>

                        <!-- Pricing Tiers list -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="flex items-center justify-between mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                                <div class="space-y-0.5">
                                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Các gói tùy chọn & Mức giá (Nhiều Option)</h3>
                                    <p class="text-xs text-gray-500">Thêm các gói/mức giá khác nhau nếu khóa học của bạn có nhiều sự lựa chọn (VIP, Standard, Pro...)</p>
                                </div>
                                <button type="button" @click="addOption()" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition duration-150">
                                    + Thêm gói mới
                                </button>
                            </div>

                            <div class="space-y-4">
                                <div x-show="options.length === 0" class="text-center py-6 border border-dashed border-gray-250 dark:border-gray-800 rounded-xl">
                                    <p class="text-sm text-gray-500">Chưa có tùy chọn giá nào. Khóa học sẽ bán với mức giá mặc định ở cột bên phải.</p>
                                </div>

                                <template x-for="(option, index) in options" :key="index">
                                    <div class="p-4 border border-gray-200 dark:border-gray-800 rounded-xl bg-gray-50/50 dark:bg-white/[0.01] relative space-y-3">
                                        <button type="button" @click="removeOption(index)" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 transition duration-150" title="Xóa gói này">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>

                                        <input type="hidden" :name="'options[' + index + '][id]'" :value="option.id">

                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3 pr-8">
                                            <div>
                                                <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Tên gói / Tùy chọn *</label>
                                                <input type="text" :name="'options[' + index + '][name]'" x-model="option.name" required class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                            </div>
                                            <div>
                                                <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Giá bán gốc (VND) *</label>
                                                <input type="number" :name="'options[' + index + '][price]'" x-model="option.price" required class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                            </div>
                                            <div>
                                                <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Giá khuyến mãi (VND)</label>
                                                <input type="number" :name="'options[' + index + '][sale_price]'" x-model="option.sale_price" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Đặc quyền & Mô tả (Mỗi đặc quyền cách nhau bằng dòng mới)</label>
                                            <textarea :name="'options[' + index + '][description]'" x-model="option.description" rows="2" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"></textarea>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: CURRICULUM -->
                    <div x-show="activeTab === 'curriculum'" class="space-y-6" style="display: none;">
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="flex items-center justify-between mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                                <div>
                                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Chương trình bài giảng (Curriculum)</h3>
                                    <p class="text-xs text-gray-500">Thêm chương mục (Module) và các bài học (Lesson) con bên trong để phân phối nội dung LMS.</p>
                                </div>
                                <button type="button" @click="newModuleTitle = ''; showModuleModal = true" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition">
                                    + Thêm chương mục mới
                                </button>
                            </div>

                            <div class="space-y-6" id="modules-list" x-init="initModulesSortable($el)">
                                <div x-show="modules.length === 0" class="text-center py-12 border border-dashed border-gray-200 dark:border-gray-800 rounded-2xl flex flex-col items-center justify-center">
                                    <div class="p-3 bg-brand-50 text-brand-500 rounded-full mb-3 dark:bg-brand-500/10">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                    </div>
                                    <h4 class="text-sm font-semibold text-gray-850 dark:text-white">Chưa có bài học nào được cấu hình</h4>
                                    <p class="text-xs text-gray-500 mt-1 max-w-sm">Hãy thêm chương mục học đầu tiên để bắt đầu xây dựng chương trình giảng dạy của bạn.</p>
                                    <button type="button" @click="newModuleTitle = ''; showModuleModal = true" class="mt-4 px-4 py-2 text-xs font-semibold text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition">
                                        Thêm chương học mới
                                    </button>
                                </div>

                                <template x-for="(module, mIndex) in modules" :key="module.id">
                                    <div class="module-item border border-gray-200 dark:border-gray-800 rounded-xl bg-gray-50/50 dark:bg-transparent overflow-hidden" :data-module-id="module.id">
                                        <!-- Module Header -->
                                        <div class="px-5 py-3.5 bg-gray-100/70 dark:bg-gray-850/50 flex items-center justify-between border-b border-gray-200 dark:border-gray-800">
                                            <div class="flex items-center gap-2.5">
                                                <div class="drag-handle-module cursor-move text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 pr-1">
                                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M7 2a2 2 0 11-4 0 2 2 0 014 0zM7 8a2 2 0 11-4 0 2 2 0 014 0zM7 14a2 2 0 11-4 0 2 2 0 014 0zM17 2a2 2 0 11-4 0 2 2 0 014 0zM17 8a2 2 0 11-4 0 2 2 0 014 0zM17 14a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                    </svg>
                                                </div>
                                                <span class="text-xs font-bold text-gray-500 dark:text-gray-400 font-mono" x-text="'CHƯƠNG ' + (mIndex + 1) + ':'"></span>
                                                <h4 class="text-sm font-bold text-gray-900 dark:text-white" x-text="module.title"></h4>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <button type="button" @click="openLessonModal(module)" class="px-2.5 py-1 text-[11px] font-bold text-brand-500 bg-white border border-brand-200 hover:bg-brand-50 rounded dark:bg-gray-800 dark:border-brand-500/20 dark:hover:bg-brand-500/10 transition">
                                                    + Thêm bài giảng
                                                </button>
                                                <button type="button" @click="openEditModuleModal(module)" class="p-1 text-gray-400 hover:text-brand-500 rounded transition" title="Sửa tên chương">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>
                                                <button type="button" @click="deleteModule(module.id, mIndex)" class="p-1 text-gray-400 hover:text-red-500 rounded transition" title="Xóa chương này">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                                <button type="button" @click="module.is_collapsed = !module.is_collapsed" class="p-1 text-gray-400 hover:text-brand-500 rounded transition" title="Thu gọn / Mở rộng">
                                                    <svg class="w-4 h-4 transform transition-transform duration-200" :class="module.is_collapsed ? '' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Lessons list inside Module -->
                                        <div class="lessons-list p-4 space-y-2.5 bg-white dark:bg-transparent" :data-module-id="module.id" x-init="initLessonsSortable($el, module)" x-show="!module.is_collapsed" x-transition>
                                            <div x-show="!module.lessons || module.lessons.length === 0" class="text-center py-4 text-xs text-gray-400 dark:text-gray-500">
                                                Chưa có bài học nào trong chương mục này.
                                            </div>
                                            
                                            <template x-for="(lesson, lIndex) in module.lessons" :key="lesson.id">
                                                <div class="lesson-item px-4 py-3 border border-gray-100 dark:border-gray-800 rounded-lg hover:border-gray-200 dark:hover:border-gray-700 flex items-center justify-between bg-gray-50/20 dark:bg-white/[0.01]" :data-lesson-id="lesson.id">
                                                    <div class="flex items-center gap-3">
                                                        <div class="drag-handle-lesson cursor-move text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 pr-0.5">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
                                                            </svg>
                                                        </div>
                                                        <div class="w-6 h-6 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 text-xs font-semibold dark:bg-gray-800 dark:text-gray-400 font-mono" x-text="mIndex + 1 + '.' + (lIndex + 1)"></div>
                                                        <div>
                                                            <span class="block text-xs font-semibold text-gray-805 dark:text-white" x-text="lesson.title"></span>
                                                            <span x-show="lesson.video_url" class="inline-flex items-center gap-1 text-[10px] text-gray-450 dark:text-gray-500 font-mono mt-0.5" x-text="'Video URL: ' + lesson.video_url"></span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="openEditLessonModal(module, lesson)" class="p-1 text-gray-400 hover:text-brand-500 rounded transition" title="Sửa bài học này">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                            </svg>
                                                        </button>
                                                        <button type="button" @click="deleteLesson(lesson.id, module, lIndex)" class="p-1 text-gray-400 hover:text-red-500 rounded transition" title="Xóa bài học này">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 3: ADDITIONAL -->
                    <div x-show="activeTab === 'additional'" class="space-y-6" style="display: none;">
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cấu hình tích hợp & Tiếp thị nâng cao</h3>
                            
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="landing_page_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Chọn Landing Page nội bộ liên kết</label>
                                        <select name="landing_page_id" id="landing_page_id" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-750 dark:text-white/90">
                                            <option value="">-- Không chọn (Mặc định dùng link ngoài) --</option>
                                            @foreach($landingPages as $lp)
                                                <option value="{{ $lp->id }}" {{ old('landing_page_id', $course->landing_page_id) == $lp->id ? 'selected' : '' }}>
                                                    {{ $lp->title }} ({{ $lp->slug }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="external_landing_page_url" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Hoặc Đường dẫn Landing Page ngoài</label>
                                        <input type="text" name="external_landing_page_url" id="external_landing_page_url" value="{{ old('external_landing_page_url', $course->external_landing_page_url) }}" placeholder="https://..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="zoom_url" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Đường dẫn lớp học Zoom trực tuyến</label>
                                        <input type="text" name="zoom_url" id="zoom_url" value="{{ old('zoom_url', $course->zoom_url) }}" placeholder="https://zoom.us/j/..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                    <div>
                                        <label for="getresponse_sequence_id" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">ID chuỗi email GetResponse (Email Sequence ID)</label>
                                        <input type="text" name="getresponse_sequence_id" id="getresponse_sequence_id" value="{{ old('getresponse_sequence_id', $course->getresponse_sequence_id) }}" placeholder="Ví dụ: aB34" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                </div>

                                <div>
                                    <label for="webhook_mapping_keywords" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Từ khóa đồng bộ Mapping Webhook (Cách nhau bằng dấu phẩy)</label>
                                    <input type="text" name="webhook_mapping_keywords" id="webhook_mapping_keywords" value="{{ old('webhook_mapping_keywords', $course->webhook_mapping_keywords) }}" placeholder="Ví dụ: nhanqua, coachingnhanqua, coaching_21_ngay" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="affiliate_commission_type" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Kiểu chia hoa hồng giới thiệu (Affiliate)</label>
                                        <select name="affiliate_commission_type" id="affiliate_commission_type" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-750 dark:text-white/90">
                                            <option value="percent" {{ old('affiliate_commission_type', $course->affiliate_commission_type) == 'percent' ? 'selected' : '' }}>Phần trăm hoa hồng (%)</option>
                                            <option value="fixed" {{ old('affiliate_commission_type', $course->affiliate_commission_type) == 'fixed' ? 'selected' : '' }}>Số tiền cố định (VND)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="affiliate_commission_value" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Giá trị hoa hồng chi trả</label>
                                        <input type="number" name="affiliate_commission_value" id="affiliate_commission_value" value="{{ old('affiliate_commission_value', $course->affiliate_commission_value ?: 0) }}" min="0" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Links & Support / Thank you settings -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Liên kết & Hỗ trợ hệ thống</h3>
                            
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="zalo_group_url" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Link nhóm Zalo học tập</label>
                                        <input type="url" name="zalo_group_url" id="zalo_group_url" value="{{ old('zalo_group_url', $course->zalo_group_url) }}" placeholder="https://zalo.me/g/..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                    <div>
                                        <label for="support_phone" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Hotline hỗ trợ</label>
                                        <input type="text" name="support_phone" id="support_phone" value="{{ old('support_phone', $course->support_phone) }}" placeholder="09xxxxxxxx" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Cài đặt Trang cảm ơn (Thank You Page)</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="thank_you_title" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tiêu đề trang cảm ơn</label>
                                    <input type="text" name="thank_you_title" id="thank_you_title" value="{{ old('thank_you_title', $course->thank_you_title) }}" placeholder="Ví dụ: Đăng ký thành công!" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>

                                <div>
                                    <label for="thank_you_pending_message" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Thông báo chờ thanh toán (Hướng dẫn chuyển khoản)</label>
                                    <textarea name="thank_you_pending_message" id="thank_you_pending_message" rows="3" placeholder="Thông tin số tài khoản và cú pháp chuyển khoản..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('thank_you_pending_message', $course->thank_you_pending_message) }}</textarea>
                                </div>

                                <div>
                                    <label for="thank_you_success_message" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Thông báo thanh toán thành công (Lời chúc mừng)</label>
                                    <textarea name="thank_you_success_message" id="thank_you_success_message" rows="3" placeholder="Chào mừng học viên đến với khóa học..." class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('thank_you_success_message', $course->thank_you_success_message) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar Pane (1 Column) - Consolidated settings -->
                <div class="space-y-6">
                    
                    <!-- DISPLAY CONFIG -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">CẤU HÌNH HIỂN THỊ</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="block text-xs font-semibold text-gray-800 dark:text-white">Hiện lên trên web</span>
                                    <span class="text-[10px] text-gray-500">Hiển thị khóa học công khai cạnh danh sách trang chủ</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="show_on_web" value="1" {{ old('show_on_web', $course->show_on_web) ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-brand-500"></div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="block text-xs font-semibold text-gray-800 dark:text-white">Schedule</span>
                                    <span class="text-[10px] text-gray-500">Đặt lịch mở tự động mở/đóng bán</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_scheduled" value="1" {{ old('is_scheduled', $course->is_scheduled) ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-brand-500"></div>
                                </label>
                            </div>

                            <div>
                                <label for="status" class="block mb-1.5 text-xs font-medium text-gray-700 dark:text-gray-300">Trạng thái bán</label>
                                <select name="status" id="status" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="active" {{ old('status', $course->status) == 'active' ? 'selected' : '' }}>Đang mở bán (Active)</option>
                                    <option value="inactive" {{ old('status', $course->status) == 'inactive' ? 'selected' : '' }}>Đóng bán (Inactive)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- FEATURED IMAGE -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">FEATURED IMAGE</h3>
                        
                        <div class="space-y-4">
                            <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-200 dark:border-gray-800 rounded-xl bg-gray-50/50 dark:bg-transparent">
                                @if($course->thumbnail)
                                    <img src="{{ $course->thumbnail }}" alt="Thumbnail" class="max-h-32 object-cover rounded mb-2">
                                @else
                                    <span class="text-xs text-gray-400 block mb-2">Chưa có ảnh thumbnail</span>
                                @endif
                            </div>

                            <div>
                                <label for="thumbnail_file" class="block mb-1.5 text-xs font-medium text-gray-705 dark:text-gray-350">Chọn file ảnh đại diện mới</label>
                                <input type="file" name="thumbnail_file" id="thumbnail_file" accept="image/*" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer">
                            </div>
                            
                            <div class="relative flex py-2 items-center">
                                <div class="flex-grow border-t border-gray-200 dark:border-gray-800"></div>
                                <span class="flex-shrink mx-3 text-gray-400 text-[10px] uppercase font-bold">Hoặc</span>
                                <div class="flex-grow border-t border-gray-200 dark:border-gray-800"></div>
                            </div>
                            
                            <div>
                                <label for="thumbnail" class="block mb-1.5 text-xs font-medium text-gray-705 dark:text-gray-350">Đường dẫn ảnh tĩnh (URL)</label>
                                <input type="text" name="thumbnail" id="thumbnail" value="{{ old('thumbnail', $course->thumbnail) }}" placeholder="/images/logo/logo-icon.svg" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>
                    </div>

                    <!-- INTRO VIDEO -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">INTRO VIDEO</h3>
                        
                        <div>
                            <label for="intro_video_url" class="block mb-1.5 text-xs font-medium text-gray-705 dark:text-gray-300">Add from URL (YouTube, Vimeo...)</label>
                            <input type="text" name="intro_video_url" id="intro_video_url" value="{{ old('intro_video_url', $course->intro_video_url) }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        </div>
                    </div>

                    <!-- PRICING MODEL -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]" x-data="{ model: '{{ old('pricing_model', $course->pricing_model) }}' }">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">PRICING MODEL</h3>
                        
                        <div class="space-y-4">
                            <!-- Radio model selection -->
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-800 dark:text-white cursor-pointer select-none">
                                    <input type="radio" name="pricing_model" value="free" x-model="model" class="text-brand-500 focus:ring-brand-500 border-gray-300">
                                    Free
                                </label>
                                <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-800 dark:text-white cursor-pointer select-none">
                                    <input type="radio" name="pricing_model" value="paid" x-model="model" class="text-brand-500 focus:ring-brand-500 border-gray-300">
                                    Paid
                                </label>
                            </div>

                            <div x-show="model === 'paid'" class="space-y-3">
                                <div>
                                    <label for="price" class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Bán giá gốc (VND) *</label>
                                    <input type="number" name="price" id="price" value="{{ old('price', $course->price) }}" min="0" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>
                                <div>
                                    <label for="sale_price" class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Đơn giá ưu đãi (VND)</label>
                                    <input type="number" name="sale_price" id="sale_price" value="{{ old('sale_price', $course->sale_price) }}" min="0" placeholder="Trống nếu bán giá gốc" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Category / product_type card -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">Phân loại & Sản phẩm</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="product_type" class="block mb-1.5 text-xs font-medium text-gray-700 dark:text-gray-300">Phân loại sản phẩm *</label>
                                <select name="product_type" id="product_type" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-700 dark:text-white/90">
                                    <option value="course" {{ old('product_type', $course->product_type) == 'course' ? 'selected' : '' }}>Khóa học (Course)</option>
                                    <option value="book" {{ old('product_type', $course->product_type) == 'book' ? 'selected' : '' }}>Sách / Tài liệu (Book)</option>
                                    <option value="coaching" {{ old('product_type', $course->product_type) == 'coaching' ? 'selected' : '' }}>Coaching 1-1</option>
                                    <option value="event" {{ old('product_type', $course->product_type) == 'event' ? 'selected' : '' }}>Vé sự kiện (Event)</option>
                                    <option value="community" {{ old('product_type', $course->product_type) == 'community' ? 'selected' : '' }}>Cộng đồng (Community)</option>
                                    <option value="digital_product" {{ old('product_type', $course->product_type) == 'digital_product' ? 'selected' : '' }}>Sản phẩm số</option>
                                </select>
                            </div>

                            <div>
                                <label for="category" class="block mb-1.5 text-xs font-medium text-gray-700 dark:text-gray-300">Chuyên khoa học tập (Category)</label>
                                <select name="category" id="category" class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-lg bg-white dark:bg-gray-900 dark:border-gray-700 dark:text-white/90">
                                    <option value="">-- Không chọn (Mặc định) --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->slug }}" {{ old('category', $course->category) == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- Dynamic Modals for Curriculum Management -->
        
        <!-- 1. Add Module Modal -->
        <div x-show="showModuleModal" class="relative z-[99999]" style="display: none;">
            <div x-show="showModuleModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity backdrop-blur-sm" style="background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px);"></div>
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="showModuleModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-950 px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6 border border-gray-150 dark:border-gray-800">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Thêm chương mục mới</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="new_module_title" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Tên chương mục (Module Title) *</label>
                                <input type="text" x-model="newModuleTitle" id="new_module_title" placeholder="Ví dụ: Giới thiệu & Tổng quan" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-6 sm:flex sm:flex-row-reverse gap-3">
                            <button type="button" @click="createModule()" class="inline-flex w-full sm:w-auto justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-600 transition">
                                Thêm mới
                            </button>
                            <button type="button" @click="showModuleModal = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-gray-900 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 sm:mt-0 sm:w-auto transition">
                                Hủy bỏ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Add Lesson Modal -->
        <div x-show="showLessonModal" class="relative z-[99999]" style="display: none;">
            <div x-show="showLessonModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity backdrop-blur-sm" style="background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px);"></div>
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="showLessonModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-950 px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-xl sm:p-6 border border-gray-150 dark:border-gray-800">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Thêm bài học mới</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="new_lesson_title" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Tiêu đề bài học *</label>
                                <input type="text" x-model="newLessonTitle" id="new_lesson_title" placeholder="Ví dụ: Bài 1: Tư duy đúng về phát triển bản thân" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="new_lesson_video" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Link video bài học (YouTube URL/Vimeo...)</label>
                                <input type="text" x-model="newLessonVideo" id="new_lesson_video" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="new_lesson_content" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Nội dung bài học</label>
                                <textarea x-model="newLessonContent" id="new_lesson_content" rows="3" placeholder="Tóm tắt lý thuyết, dán tài liệu học tập..." class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"></textarea>
                            </div>
                            <div>
                                <label for="new_lesson_homework" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Yêu cầu bài tập (Homework Requirement)</label>
                                <textarea x-model="newLessonHomework" id="new_lesson_homework" rows="2" placeholder="Ví dụ: Viết 3 mục tiêu bạn muốn thực hiện..." class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"></textarea>
                            </div>
                            <div>
                                <label for="new_lesson_attachment" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Tài liệu đính kèm bài học (PDF, ZIP, DOC, hình ảnh...)</label>
                                <input type="file" id="new_lesson_attachment" class="w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 transition">
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-6 sm:flex sm:flex-row-reverse gap-3">
                            <button type="button" @click="createLesson()" class="inline-flex w-full sm:w-auto justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-600 transition">
                                Thêm bài học
                            </button>
                            <button type="button" @click="showLessonModal = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-gray-900 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 sm:mt-0 sm:w-auto transition">
                                Hủy bỏ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Edit Lesson Modal -->
        <div x-show="showEditLessonModal" class="relative z-[99999]" style="display: none;">
            <div x-show="showEditLessonModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity backdrop-blur-sm" style="background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px);"></div>
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="showEditLessonModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-950 px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-xl sm:p-6 border border-gray-150 dark:border-gray-800">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Chỉnh sửa bài học</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="edit_lesson_title" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Tiêu đề bài học *</label>
                                <input type="text" x-model="editLessonTitle" id="edit_lesson_title" placeholder="Ví dụ: Bài 1: Tư duy đúng" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="edit_lesson_video" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Link video bài học (YouTube URL/Vimeo...)</label>
                                <input type="text" x-model="editLessonVideo" id="edit_lesson_video" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                            <div>
                                <label for="edit_lesson_content" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Nội dung bài học</label>
                                <textarea x-model="editLessonContent" id="edit_lesson_content" rows="3" placeholder="Tóm tắt lý thuyết, dán tài liệu học tập..." class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"></textarea>
                            </div>
                            <div>
                                <label for="edit_lesson_homework" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Yêu cầu bài tập (Homework Requirement)</label>
                                <textarea x-model="editLessonHomework" id="edit_lesson_homework" rows="2" placeholder="Ví dụ: Viết 3 mục tiêu..." class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"></textarea>
                            </div>
                            <div>
                                <label for="edit_lesson_attachment" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Thay đổi tài liệu đính kèm (PDF, ZIP, DOC, hình ảnh...)</label>
                                <input type="file" id="edit_lesson_attachment" class="w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 transition">
                                <div x-show="activeLessonForEdit && activeLessonForEdit.attachment_path" class="mt-2 text-xs text-gray-400">
                                    Tài liệu hiện tại: <a :href="activeLessonForEdit ? '/storage/' + activeLessonForEdit.attachment_path : '#'" target="_blank" class="text-brand-500 underline" x-text="activeLessonForEdit && activeLessonForEdit.attachment_path ? activeLessonForEdit.attachment_path.split('/').pop() : ''"></a>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-6 sm:flex sm:flex-row-reverse gap-3">
                            <button type="button" @click="updateLesson()" class="inline-flex w-full sm:w-auto justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-600 transition">
                                Lưu bài học
                            </button>
                            <button type="button" @click="showEditLessonModal = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-gray-900 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 sm:mt-0 sm:w-auto transition">
                                Hủy bỏ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Edit Module Modal -->
        <div x-show="showEditModuleModal" class="relative z-[99999]" style="display: none;">
            <div x-show="showEditModuleModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity backdrop-blur-sm" style="background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px);"></div>
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="showEditModuleModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-950 px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6 border border-gray-150 dark:border-gray-800">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Chỉnh sửa chương mục</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="edit_module_title" class="block mb-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Tên chương mục (Module Title) *</label>
                                <input type="text" x-model="editModuleTitle" id="edit_module_title" placeholder="Ví dụ: Giới thiệu & Tổng quan" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-6 sm:flex sm:flex-row-reverse gap-3">
                            <button type="button" @click="updateModule()" class="inline-flex w-full sm:w-auto justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-600 transition">
                                Lưu thay đổi
                            </button>
                            <button type="button" @click="showEditModuleModal = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-gray-900 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 sm:mt-0 sm:w-auto transition">
                                Hủy bỏ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .lessons-list {
            min-height: 45px;
        }
        .ghost-class {
            opacity: 0.45;
            background-color: rgb(239 246 255 / 0.5) !important;
            border: 2px dashed rgb(59 130 246 / 0.5) !important;
        }
    </style>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
@endpush
