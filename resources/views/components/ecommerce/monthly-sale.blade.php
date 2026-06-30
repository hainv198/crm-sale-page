@props([
    'salesData' => [],
    'monthLabels' => []
])

<div
    class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-5 pt-5 sm:px-6 sm:pt-6 dark:border-gray-800 dark:bg-white/[0.03]">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
            Số lượng đơn hàng theo tháng
        </h3>
    </div>

    <div class="max-w-full overflow-x-auto custom-scrollbar">
        <div id="monthlySalesChart" class="-ml-5 h-full min-w-[690px] pl-2 xl:min-w-full"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const renderMonthlySalesChart = () => {
            if (window.ApexCharts && document.querySelector('#monthlySalesChart')) {
                document.querySelector('#monthlySalesChart').innerHTML = '';
                
                const options = {
                    series: [{
                        name: "Đơn hàng",
                        data: @json($salesData),
                    }],
                    colors: ["#465fff"],
                    chart: {
                        fontFamily: "Inter, sans-serif",
                        type: "bar",
                        height: 180,
                        toolbar: {
                            show: false,
                        },
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: "30%",
                            borderRadius: 4,
                            borderRadiusApplication: "end",
                        },
                    },
                    dataLabels: {
                        enabled: false,
                    },
                    stroke: {
                        show: true,
                        width: 4,
                        colors: ["transparent"],
                    },
                    xaxis: {
                        categories: @json($monthLabels),
                        axisBorder: {
                            show: false,
                        },
                        axisTicks: {
                            show: false,
                        },
                    },
                    legend: {
                        show: false,
                    },
                    yaxis: {
                        title: false,
                        labels: {
                            formatter: function(val) {
                                return Math.round(val);
                            }
                        }
                    },
                    grid: {
                        yaxis: {
                            lines: {
                                show: true,
                            },
                        },
                    },
                    fill: {
                        opacity: 1,
                    },
                    tooltip: {
                        x: {
                            show: true,
                        },
                        y: {
                            formatter: function (val) {
                                return val + " đơn";
                            },
                        },
                    },
                };

                const chart = new window.ApexCharts(document.querySelector('#monthlySalesChart'), options);
                chart.render();
            } else {
                setTimeout(renderMonthlySalesChart, 100);
            }
        };

        renderMonthlySalesChart();
    });
</script>
