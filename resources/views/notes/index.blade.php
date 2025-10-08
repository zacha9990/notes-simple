<div class="max-w-4xl mx-auto px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        
        <x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Daftar Catatan') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- Kalau belum ada catatan --}}
            @if ($notes->isEmpty())
                <div class="text-center py-20">
                    <h3 class="text-lg text-gray-600">Belum ada catatan</h3>
                    <p class="text-gray-400 mt-2">Mulai dengan membuat catatan pertamamu.</p>
                </div>
            @else
                {{-- Grid catatan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($notes as $note)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all duration-200 group">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-800 group-hover:text-blue-600 transition">
                                    {{ $note->title }}
                                </h3>
                                <p class="text-gray-600 mt-2 mb-4 text-sm leading-relaxed">
                                    {{ Str::limit($note->content, 120) }}
                                </p>

                                <div class="flex justify-between items-center text-sm">
                                    <div class="flex space-x-3">
                                        <a href="{{ route('notes.show', $note) }}"
                                        class="text-blue-600 font-medium hover:underline mr-2">Lihat</a>

                                        <a href="{{ route('notes.edit', $note) }}"
                                        class="text-yellow-600 font-medium hover:underline">Edit</a>
                                    </div>

                                    <form action="{{ route('notes.destroy', $note) }}" method="POST"
                                        onsubmit="return confirm('Hapus catatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-500 hover:text-red-700 font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tombol Tambah Catatan --}}
        <a href="{{ route('notes.create') }}"
           class="fixed bottom-8 right-8 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-full shadow-lg transition flex items-center space-x-2">
            <span class="text-lg">+</span>
            <span class="hidden sm:inline">Tambah Catatan</span>
        </a>
    </div>
</x-app-layout>

    </div>
</div>