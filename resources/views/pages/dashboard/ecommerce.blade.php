@extends('layouts.app')

@section('content')
  <div class="grid grid-cols-12 gap-4 md:gap-6">
    <div class="col-span-12 space-y-6 xl:col-span-7">
      <x-ecommerce.ecommerce-metrics :totalCustomers="$totalCustomers" :totalOrders="$totalOrders" :totalRevenue="$totalRevenue" :successRate="$successRate" />
      <x-ecommerce.monthly-sale :salesData="$salesData" :monthLabels="$monthLabels" />
    </div>
    <div class="col-span-12 xl:col-span-5">
        <x-ecommerce.monthly-target :monthlyTarget="$monthlyTarget" :thisMonthRevenue="$thisMonthRevenue" :todayRevenue="$todayRevenue" :targetPercentage="$targetPercentage" />
    </div>

    <div class="col-span-12">
      <x-ecommerce.statistics-chart :monthLabels="$monthLabels" :salesData="$salesData" :revenueData="$revenueData" />
    </div>

    <div class="col-span-12 xl:col-span-5">
      <x-ecommerce.customer-demographic :sourcesList="$sourcesList" />
    </div>

    <div class="col-span-12 xl:col-span-7">
      <x-ecommerce.recent-orders :orders="$recentOrders" />
    </div>
  </div>
@endsection

