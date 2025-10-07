<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Detail Catatan') }}
            </h2>
            <a href="{{ route('notes.index') }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
               ← Kembali ke daftar
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                {{-- Judul --}}
                <h1 class="text-3xl font-bold text-gray-900 mb-4">
                    {{ $note->title }}
                </h1>

                {{-- Info kecil --}}
                <div class="flex items-center justify-between text-sm text-gray-500 mb-6">
                    <p>Dibuat oleh <span class="font-medium text-gray-700">{{ $note->user->name }}</span></p>
                    <p>{{ $note->created_at->format('d M Y, H:i') }}</p>
                </div>

                {{-- Isi catatan --}}
                <div class="prose prose-blue max-w-none text-gray-800 leading-relaxed mb-8">
                    {!! nl2br(e($note->content)) !!}
                </div>

                {{-- Tombol aksi --}}
                <div class="flex justify-end items-center space-x-4">
                    <a href="{{ route('notes.edit', $note) }}"
                       class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition">
                        ✏️ Edit
                    </a>

                    <form action="{{ route('notes.destroy', $note) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-5 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg shadow-sm transition">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
