@props([
    'monthLabels' => [],
    'salesData' => [],
    'revenueData' => []
])

<div class="rounded-2xl border border-gray-200 bg-white px-5 pb-5 pt-5 dark:border-gray-800 dark:bg-white/[0.03] sm:px-6 sm:pt-6">
    <div class="flex flex-col gap-5 mb-6 sm:flex-row sm:justify-between">
        <div class="w-full">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white/90">
                Thống kê doanh số hàng tháng
            </h3>
            <p class="mt-1 text-gray-500 text-theme-sm dark:text-gray-400">
                Theo dõi số lượng đơn hàng và tổng doanh thu thực nhận qua các tháng gần đây
            </p>
        </div>
    </div>
    
    <div class="max-w-full overflow-x-auto custom-scrollbar">
        <div id="monthlyTrendsChart" class="-ml-4 min-w-[700px] pl-2 xl:min-w-full"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const renderCustomChart = () => {
            if (window.ApexCharts && document.querySelector('#monthlyTrendsChart')) {
                document.querySelector('#monthlyTrendsChart').innerHTML = '';
                
                const options = {
                    series: [
                        {
                            name: "Số đơn hàng",
                            data: @json($salesData),
                        },
                        {
                            name: "Doanh thu",
                            data: @json($revenueData),
                        }
                    ],
                    legend: {
                        show: true,
                        position: "top",
                        horizontalAlign: "right",
                        fontFamily: "Inter, sans-serif",
                    },
                    colors: ["#465FFF", "#10b981"],
                    chart: {
                        fontFamily: "Inter, sans-serif",
                        height: 310,
                        type: "area",
                        toolbar: {
                            show: false,
                        },
                    },
                    fill: {
                        gradient: {
                            enabled: true,
                            opacityFrom: 0.45,
                            opacityTo: 0,
                        },
                    },
                    stroke: {
                        curve: "smooth",
                        width: [2, 2],
                    },
                    xaxis: {
                        type: "category",
                        categories: @json($monthLabels),
                        axisBorder: { show: false },
                        axisTicks: { show: false },
                    },
                    yaxis: [
                        {
                            title: {
                                text: "Số đơn hàng",
                                style: {
                                    color: "#465FFF",
                                    fontWeight: 500
                                }
                            },
                            labels: {
                                formatter: function(val) {
                                    return Math.round(val);
                                }
                            }
                        },
                        {
                            opposite: true,
                            title: {
                                text: "Doanh thu (đ)",
                                style: {
                                    color: "#10b981",
                                    fontWeight: 500
                                }
                            },
                            labels: {
                                formatter: function(val) {
                                    if (val >= 1000000) {
                                        return (val / 1000000).toFixed(1) + 'M';
                                    } else if (val >= 1000) {
                                        return (val / 1000).toFixed(0) + 'k';
                                    }
                                    return val.toLocaleString('vi-VN') + ' đ';
                                }
                            }
                        }
                    ],
                    dataLabels: {
                        enabled: false,
                    },
                    grid: {
                        xaxis: { lines: { show: false } },
                        yaxis: { lines: { show: true } },
                    },
                    tooltip: {
                        shared: true,
                        intersect: false,
                        y: {
                            formatter: function (val, opts) {
                                if (opts.seriesIndex === 1) {
                                    return val.toLocaleString('vi-VN') + ' đ';
                                }
                                return val + ' đơn';
                            }
                        }
                    }
                };

                const chart = new window.ApexCharts(document.querySelector('#monthlyTrendsChart'), options);
                chart.render();
            } else {
                setTimeout(renderCustomChart, 100);
            }
        };

        renderCustomChart();
    });
</script>

