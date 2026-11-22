<footer class="fixed bottom-0 left-0 right-0 z-30 border-t border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800 text-gray-700 dark:text-gray-200 text-sm text-center py-3 shadow-[0_-2px_10px_rgba(0,0,0,0.05)] md:left-64">
    <div class="w-full px-4 flex flex-col sm:flex-row justify-center sm:justify-between items-center gap-2">
        <div>
            © {{ date('Y') }} DYTADEV. All rights reserved.
        </div>
        <div class="text-gray-500 dark:text-gray-400 flex items-center gap-2">
            <span>Version</span>
            <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ config('app.version') }}</span>
            <span class="text-xs bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 px-2 py-0.5 rounded-full">
                Updated
            </span>
        </div>
    </div>
</footer>
