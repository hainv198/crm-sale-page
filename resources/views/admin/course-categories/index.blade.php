@extends('layouts.app', ['title' => 'Quản lý Chuyên khoa / Danh mục'])

@section('content')
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <x-common.page-breadcrumb pageTitle="Chuyên khoa / Danh mục" />
    </div>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl dark:bg-green-500/15 dark:text-green-500 dark:border-green-500/20">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 mb-6 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl dark:bg-red-500/15 dark:text-red-500 dark:border-red-500/20">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3" x-data="{ 
        editing: false, 
        editName: '', 
        editSlug: '', 
        actionUrl: '{{ route('admin.course-categories.store') }}',
        
        startEdit(category) {
            this.editing = true;
            this.editName = category.name;
            this.editSlug = category.slug;
            this.actionUrl = '/admin/course-categories/' + category.id;
        },
        cancelEdit() {
            this.editing = false;
            this.editName = '';
            this.editSlug = '';
            this.actionUrl = '{{ route('admin.course-categories.store') }}';
        },
        generateSlug(nameVal) {
            return nameVal
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[đĐ]/g, 'd')
                .replace(/([^a-z0-9\s-]|_)+/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }
    }">
        <!-- Form Column (1 Column) -->
        <div class="lg:col-span-1">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 border-b border-gray-100 dark:border-gray-800 pb-3" x-text="editing ? 'Cập nhật Chuyên khoa' : 'Thêm Chuyên khoa mới'"></h3>
                
                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editing">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label for="name" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Tên chuyên khoa *</label>
                        <input type="text" name="name" id="name" x-model="editName" @input="if(!editing) editSlug = generateSlug(editName)" placeholder="Ví dụ: Cơ xương khớp" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                    </div>

                    <div>
                        <label for="slug" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Mã định danh (Slug) *</label>
                        <input type="text" name="slug" id="slug" x-model="editSlug" placeholder="Ví dụ: co-xuong-khop" class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="flex-1 inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg shadow-sm transition">
                            <span x-text="editing ? 'Lưu thay đổi' : 'Thêm mới'"></span>
                        </button>
                        <template x-if="editing">
                            <button type="button" @click="cancelEdit()" class="px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 transition">
                                Hủy
                            </button>
                        </template>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Column (2 Columns) -->
        <div class="lg:col-span-2">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="max-w-full overflow-x-auto custom-scrollbar">
                    <table class="w-full min-w-[500px]">
                        <thead>
                            <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-transparent">
                                <th class="px-5 py-3 text-left sm:px-6">
                                    <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Tên chuyên khoa</p>
                                </th>
                                <th class="px-5 py-3 text-left sm:px-6">
                                    <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Slug / Mã định danh</p>
                                </th>
                                <th class="px-5 py-3 text-right sm:px-6">
                                    <p class="font-medium text-gray-500 text-theme-xs dark:text-gray-400 uppercase">Hành động</p>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($categories as $cat)
                                <tr>
                                    <td class="px-5 py-4 sm:px-6">
                                        <span class="block font-medium text-gray-800 text-theme-sm dark:text-white/90">{{ $cat->name }}</span>
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <span class="block text-gray-800 font-mono text-theme-xs dark:text-white/90 bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded w-max">{{ $cat->slug }}</span>
                                    </td>
                                    <td class="px-5 py-4 sm:px-6 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <button type="button" @click="startEdit({{ json_encode($cat) }})" class="text-brand-500 hover:text-brand-600 font-medium text-sm transition">Sửa</button>
                                            
                                            <form action="{{ route('admin.course-categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa chuyên khoa này? Các khóa học thuộc chuyên khoa này sẽ không bị xóa nhưng sẽ mất đi nhãn phân loại.')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-600 font-medium text-sm transition">Xóa</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-6 text-center text-gray-450 dark:text-gray-500">Chưa có chuyên khoa nào trên hệ thống.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
