<div class="max-w-4xl mx-auto px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Catatan Baru') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('notes.store') }}">
                        @csrf

                        {{-- Judul --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2" for="title">
                                Judul
                            </label>
                            <input type="text" name="title" id="title"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400"
                                   placeholder="Masukkan judul catatan..." required>
                        </div>

                        {{-- Isi --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2" for="content">
                                Isi
                            </label>
                            <textarea name="content" id="content" rows="6"
                                      class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400"
                                      placeholder="Tulis isi catatan..." required></textarea>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex justify-end">
                            <a href="{{ route('notes.index') }}"
                               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition mr-2">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-black rounded-lg hover:bg-blue-700 focus:ring focus:ring-blue-300 transition">
                                Simpan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

</div></div>