<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kepala Sekolah Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <p class="text-gray-600 dark:text-gray-400">Welcome back, {{ Auth::user()->name }}!</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Statistics</h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Statistics placeholder - Reports and analytics will be displayed here.</p>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Reports</h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Access school reports and analytics.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
