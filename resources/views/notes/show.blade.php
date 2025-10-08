<div class="max-w-4xl mx-auto px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
    <x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Detail Catatan') }}
            </h2>
            <a href="{{ route('notes.index') }}"
            class="text-sm font-medium text-blue-600 hover:text-blue-800 transition">
            ← Kembali ke daftar
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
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
                    {!! Str::markdown($note->content) !!}
                </div>

                {{-- Tombol aksi --}}
                <div class="flex justify-between items-center flex-wrap gap-4">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('notes.edit', $note) }}"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition">
                            ✏️ Edit
                        </a>

                        <form action="{{ route('notes.destroy', $note) }}" method="POST" style="margin-bottom:0px" class="mb-0 flex items-center"
                            onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-5 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg shadow-sm transition">
                                🗑️ Hapus
                            </button>
                        </form>
                    </div>

                    {{-- Tombol publik --}}
                    <form action="{{ route('notes.togglePublic', $note) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="px-5 py-2 {{ $note->is_public ? 'bg-gray-500 hover:bg-gray-600' : 'bg-green-600 hover:bg-green-700' }} text-black rounded-lg shadow-sm transition">
                            {{ $note->is_public ? '🔒 Batalkan Publikasi' : '🌐 Bagikan ke Publik' }}
                        </button>
                    </form>
                </div>

                {{-- Link publik jika aktif --}}
                @if($note->is_public)
                    <div class="mt-4 bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm">
                        <div class="text-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                            <span>🔗 Catatan ini publik di:</span>
                            <a href="{{ route('public.notes.show', $note->public_uuid) }}" target="_blank"
                            class="text-blue-600 font-medium break-all hover:underline mt-2 sm:mt-0">
                                {{ route('public.notes.show', $note->public_uuid) }}
                            </a>
                        </div>
                    </div>
                @endif


                @if(auth()->id() === $note->user_id)
                    <div class="mt-6 border-t pt-4">
                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Bagikan catatan ini</h4>

                        <form action="{{ route('notes.share', $note) }}" method="POST"
                            class="flex flex-wrap items-center gap-2">
                            @csrf
                            <input type="email" name="email" placeholder="Email pengguna (contoh: user@example.com)"
                                class="flex-grow min-w-[220px] px-3 py-2 mr-2 border rounded-lg" required>

                            <select name="permission"
                                class="px-3 py-2 mr-2 border rounded-lg bg-white">
                                <option value="view">View</option>
                                <option value="edit">Edit</option>
                            </select>

                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                Bagikan
                            </button>
                        </form>

                        {{-- Daftar yang sudah dibagikan --}}
                        @if($note->sharedWith->isNotEmpty())
                            <div class="mt-4">
                                <h5 class="text-sm text-gray-600 mb-2">Sudah dibagikan ke:</h5>
                                <ul class="space-y-2">
                                    @foreach($note->sharedWith as $shared)
                                        <li class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                                            <div>
                                                <div class="text-sm font-medium">{{ $shared->name ?? $shared->email }}</div>
                                                <div class="text-xs text-gray-500">({{ $shared->email }}) — {{ $shared->pivot->permission }}</div>
                                            </div>
                                            <form action="{{ route('notes.share.revoke', [$note, $shared->id]) }}" method="POST" onsubmit="return confirm('Cabut akses untuk {{ $shared->email }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm text-red-500 hover:text-red-700">Cabut</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Komentar --}}
                <div class="mt-10 border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">💬 Komentar</h3>

                    {{-- Form tambah komentar --}}
                    @auth
                        <form action="{{ route('comments.store', $note) }}" method="POST" class="mb-6">
                            @csrf
                            <textarea name="body" rows="3"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Tulis komentar..." required></textarea>
                            <div class="flex justify-end mt-2">
                                <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Kirim
                                </button>
                            </div>
                        </form>
                    @endauth

                    {{-- Daftar komentar --}}
                    <div class="space-y-4">
                        @forelse($note->comments()->latest()->get() as $comment)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="text-sm font-semibold text-gray-800">{{ $comment->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</div>
                                    </div>

                                    @if(auth()->id() === $comment->user_id || auth()->id() === $note->user_id)
                                        <form action="{{ route('comments.destroy', [$note, $comment]) }}" method="POST"
                                            onsubmit="return confirm('Hapus komentar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-xs text-red-500 hover:text-red-700">Hapus</button>
                                        </form>
                                    @endif
                                </div>

                                <p class="mt-2 text-gray-700 whitespace-pre-line">{{ $comment->body }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 italic">Belum ada komentar.</p>
                        @endforelse
                    </div>
                </div>


            </div>
        </div>
    </div>
</x-app-layout>
</div></div>