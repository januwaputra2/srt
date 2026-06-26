@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Dashboard</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Wednesday, 08/04/2026, 12:30 AM</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button class="bg-primary hover:bg-indigo-600 text-white px-4 py-2 rounded-md shadow-sm text-sm font-medium transition-colors">
                New Order
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        
        <!-- Card 1 -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg border border-gray-100 dark:border-gray-700 relative">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Today's Orders</p>
                        <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-white">6</p>
                        <p class="mt-2 text-sm text-green-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                            500% <span class="text-gray-500 dark:text-gray-400 ml-1">Since yesterday</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="h-1 w-full bg-primary/20 absolute bottom-0"></div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg border border-gray-100 dark:border-gray-700 relative">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Today's Earnings</p>
                        <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-white">$4,851.00</p>
                        <p class="mt-2 text-sm text-green-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                            106.25% <span class="text-gray-500 dark:text-gray-400 ml-1">Since yesterday</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg border border-gray-100 dark:border-gray-700 relative">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Today's Customer</p>
                        <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-white">5</p>
                        <p class="mt-2 text-sm text-green-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                            400% <span class="text-gray-500 dark:text-gray-400 ml-1">Since yesterday</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- end stats -->

    <!-- Main Content Area split -->
    <div class="flex flex-col lg:flex-row gap-6">
        
        <!-- Left wide column -->
        <div class="w-full lg:w-2/3 space-y-6">
            <!-- Chart placeholder -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-100 dark:border-gray-700 p-6 min-h-[400px] flex flex-col">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Sales This Month</h3>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">$9,887.00</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-green-600 flex items-center justify-end">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                            888.70%
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Since Previous Month</p>
                    </div>
                </div>
                
                <!-- Mock Chart visual -->
                <div class="flex-1 mt-4 relative w-full border-b border-l border-gray-200 dark:border-gray-700 flex items-end">
                    <!-- Just a dummy visual curve -->
                    <svg class="absolute bottom-0 w-full h-[80%] text-primary/40 -mt-2" preserveAspectRatio="none" viewBox="0 0 100 100">
                        <path d="M0,80 Q20,80 50,90 T100,50 L100,100 L0,100 Z" fill="currentColor" fill-opacity="0.3"></path>
                        <path d="M0,80 Q20,80 50,90 T100,50" fill="none" stroke="currentColor" stroke-width="2"></path>
                        <circle cx="50" cy="90" r="2" fill="currentColor"></circle>
                        <circle cx="100" cy="50" r="2" fill="currentColor"></circle>
                        <circle cx="0" cy="80" r="2" fill="currentColor"></circle>
                    </svg>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                 <!-- Payment Method -->
                 <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-4">Payment Method (Today)</h3>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-sm text-gray-600 dark:text-gray-300">Upι</span>
                        <span class="text-sm font-medium">$3,759.00</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-sm text-gray-600 dark:text-gray-300">Cash</span>
                        <span class="text-sm font-medium">$1,092.00</span>
                    </div>
                 </div>

                 <!-- Top Selling Dish -->
                 <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-4">Top Selling Dish (Today)</h3>
                    <div class="flex justify-between items-center py-2">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded bg-orange-100 text-orange-600 flex items-center justify-center text-xs font-bold">C</div>
                            <span class="text-sm text-gray-600 dark:text-gray-300">Chicken Manchurian</span>
                        </div>
                        <span class="text-sm font-medium">$1,040.00</span>
                    </div>
                 </div>
            </div>
        </div>

        <!-- Right narrow column -->
        <div class="w-full lg:w-1/3">
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-100 dark:border-gray-700 p-6 h-full border-t-4 border-t-primary">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-md font-semibold text-gray-900 dark:text-white">Today's Orders</h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">6 Total</span>
                </div>
    
                <div class="space-y-4">
                    <!-- Order item -->
                    <div class="flex items-start justify-between border-b border-gray-100 dark:border-gray-700 pb-4">
                        <div class="flex gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-primary flex items-center justify-center font-bold text-sm">
                                T-1
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Dine In</p>
                                <p class="text-xs text-gray-500">Order #10 - 4 Item(s)</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">$630.00</p>
                            <span class="inline-flex text-[10px] font-medium bg-blue-100 text-blue-800 px-2 rounded-full mt-1">Confirmed</span>
                        </div>
                    </div>

                    <!-- Order item -->
                    <div class="flex items-start justify-between border-b border-gray-100 dark:border-gray-700 pb-4">
                        <div class="flex gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-50 dark:bg-purple-900/30 text-purple-600 flex items-center justify-center font-bold text-sm">
                                T-1
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Dudley Hermiston</p>
                                <p class="text-xs text-gray-500">Order #8 - 4 Item(s)</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">$1,407.00</p>
                            <span class="inline-flex text-[10px] font-medium bg-yellow-100 text-yellow-800 px-2 rounded-full mt-1">Placed</span>
                        </div>
                    </div>

                    <!-- Order item -->
                    <div class="flex items-start justify-between border-b border-gray-100 dark:border-gray-700 pb-4">
                        <div class="flex gap-3">
                            <div class="w-10 h-10 rounded-lg bg-pink-50 dark:bg-pink-900/30 text-pink-600 flex items-center justify-center font-bold text-sm">
                                T-3
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Forrest Parker</p>
                                <p class="text-xs text-gray-500">Order #4 - 3 Item(s)</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">$1,029.00</p>
                            <span class="inline-flex text-[10px] font-medium bg-yellow-100 text-yellow-800 px-2 rounded-full mt-1">Placed</span>
                        </div>
                    </div>
                </div>
                
                <button class="w-full mt-6 py-2 border border-gray-200 dark:border-gray-700 rounded-md text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    View All Orders
                </button>
            </div>
        </div>

    </div>
</div>
@endsection
