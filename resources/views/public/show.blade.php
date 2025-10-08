<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $note->title }} — Catatan Publik</title>
    <!-- Scripts -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <script src="{{ mix('js/app.js') }}" defer></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white shadow-lg rounded-2xl p-8 max-w-3xl w-full">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $note->title }}</h1>
        <div class="text-gray-700 whitespace-pre-line leading-relaxed">
            {{ $note->content }}
        </div>
        <div class="mt-8 text-right text-sm text-gray-400">
            Dibagikan melalui <a href="{{ url('/') }}" class="underline text-blue-500">NoteApp</a>
        </div>
    </div>
</body>
</html>
