@props([
    'monthlyTarget' => 50000000,
    'thisMonthRevenue' => 0,
    'todayRevenue' => 0,
    'targetPercentage' => 0
])

<div class="rounded-2xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-white/[0.03]">
    <div class="shadow-default rounded-2xl bg-white px-5 pb-11 pt-5 dark:bg-gray-900 sm:px-6 sm:pt-6">
        <div class="flex justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                    Mục tiêu tháng này
                </h3>
                <p class="mt-1 text-theme-sm text-gray-500 dark:text-gray-400">
                    Chỉ tiêu doanh thu đề ra cho tháng này
                </p>
            </div>
        </div>
        <div class="relative max-h-[195px]">
            {{-- Chart --}}
            <div id="monthlyTargetChart" class="h-full"></div>
            <span class="absolute left-1/2 top-[85%] -translate-x-1/2 -translate-y-[85%] rounded-full bg-success-50 px-3 py-1 text-xs font-medium text-success-600 dark:bg-success-500/15 dark:text-success-500">
                {{ $targetPercentage }}% đạt được
            </span>
        </div>
        <p class="mx-auto mt-1.5 w-full max-w-[380px] text-center text-sm text-gray-500 sm:text-base">
            @if($todayRevenue > 0)
                Hôm nay hệ thống ghi nhận {{ number_format($todayRevenue, 0, ',', '.') }}đ doanh thu mới. Cố gắng đạt chỉ tiêu!
            @else
                Hôm nay chưa có doanh thu mới. Hãy tiếp tục tối ưu chiến dịch!
            @endif
        </p>
    </div>

    <div class="flex items-center justify-center gap-5 px-6 py-3.5 sm:gap-8 sm:py-5">
        <div>
            <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">
                Chỉ tiêu
            </p>
            <p class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
                {{ number_format($monthlyTarget / 1000000, 0) }} triệu
            </p>
        </div>

        <div class="h-7 w-px bg-gray-200 dark:bg-gray-800"></div>

        <div>
            <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">
                Thực đạt
            </p>
            <p class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
                {{ number_format($thisMonthRevenue / 1000000, 2) }} triệu
            </p>
        </div>

        <div class="h-7 w-px bg-gray-200 dark:bg-gray-800"></div>

        <div>
            <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">
                Hôm nay
            </p>
            <p class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
                {{ number_format($todayRevenue, 0, ',', '.') }}đ
            </p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const renderMonthlyTargetChart = () => {
            if (window.ApexCharts && document.querySelector('#monthlyTargetChart')) {
                document.querySelector('#monthlyTargetChart').innerHTML = '';
                
                const percentage = Math.min(100, @json($targetPercentage));
                const options = {
                    series: [percentage],
                    colors: ["#465FFF"],
                    chart: {
                        fontFamily: "Inter, sans-serif",
                        type: "radialBar",
                        height: 230,
                        sparkline: {
                            enabled: true,
                        },
                    },
                    plotOptions: {
                        radialBar: {
                            startAngle: -90,
                            endAngle: 90,
                            hollow: {
                                size: "80%",
                            },
                            track: {
                                background: "#E4E7EC",
                                strokeWidth: "100%",
                                margin: 5,
                            },
                            dataLabels: {
                                name: {
                                    show: false,
                                },
                                value: {
                                    fontSize: "28px",
                                    fontWeight: "600",
                                    offsetY: 40,
                                    color: "#1D2939",
                                    formatter: function (val) {
                                        return @json($targetPercentage) + "%";
                                    },
                                },
                            },
                        },
                    },
                    fill: {
                        type: "solid",
                        colors: ["#465FFF"],
                    },
                    stroke: {
                        lineCap: "round",
                    },
                    labels: ["Tiến độ"],
                };

                const chart = new window.ApexCharts(document.querySelector('#monthlyTargetChart'), options);
                chart.render();
            } else {
                setTimeout(renderMonthlyTargetChart, 100);
            }
        };

        renderMonthlyTargetChart();
    });
</script>
