@if (session('success'))
    <div class="max-w-4xl mx-auto mt-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl shadow-sm flex items-center justify-between">
            <span class="font-medium">{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800 font-semibold">✕</button>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="max-w-4xl mx-auto mt-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-sm flex items-center justify-between">
            <span class="font-medium">{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 font-semibold">✕</button>
        </div>
    </div>
@endif
