@props(['sourcesList' => []])

<div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
    <div class="flex justify-between mb-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                Phân loại nguồn khách hàng
            </h3>
            <p class="mt-1 text-theme-sm text-gray-500 dark:text-gray-400">
                Thống kê số lượng khách hàng đăng ký từ các kênh traffic
            </p>
        </div>
    </div>

    <div class="space-y-5">
        @foreach($sourcesList as $source)
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-50 dark:bg-gray-850 p-1">
                        <img src="{{ $source['flag'] }}" alt="{{ strtolower($source['name']) }}" class="w-full h-full object-contain" />
                    </div>
                    <div>
                        <p class="text-theme-sm font-semibold text-gray-800 dark:text-white/90">
                            {{ $source['name'] }}
                        </p>
                        <span class="block text-theme-xs text-gray-500 dark:text-gray-400">
                            {{ $source['customers'] }} khách hàng
                        </span>
                    </div>
                </div>

                <div class="flex w-full max-w-[140px] items-center gap-3">
                    <div class="relative block h-2 w-full max-w-[100px] rounded-sm bg-gray-200 dark:bg-gray-850">
                        <div 
                            class="absolute left-0 top-0 flex h-full items-center justify-center rounded-sm bg-brand-500 text-xs font-medium text-white"
                            style="width: {{ $source['percentage'] }}%"
                        ></div>
                    </div>
                    <p class="text-theme-sm font-medium text-gray-800 dark:text-white/90">
                        {{ $source['percentage'] }}%
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</div>
