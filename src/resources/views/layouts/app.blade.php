<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Relaxation Salon') - リラクゼーションサロン</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    {{-- ヘッダー --}}
    <header class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('top') }}" class="text-2xl font-bold text-teal-700">Relaxation Salon</a>
            <nav class="hidden md:flex space-x-6 text-sm font-medium">
                <a href="{{ route('top') }}" class="hover:text-teal-600">トップ</a>
                <a href="{{ route('menu') }}" class="hover:text-teal-600">メニュー</a>
                <a href="{{ route('reservation.create') }}" class="hover:text-teal-600">ご予約</a>
                <a href="{{ route('access') }}" class="hover:text-teal-600">アクセス</a>
            </nav>
            {{-- モバイルメニュー --}}
            <div class="md:hidden">
                <details class="relative">
                    <summary class="cursor-pointer text-teal-700">
                        <svg class="w-6 h-6 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </summary>
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded shadow-lg py-2 z-50">
                        <a href="{{ route('top') }}" class="block px-4 py-2 hover:bg-gray-100">トップ</a>
                        <a href="{{ route('menu') }}" class="block px-4 py-2 hover:bg-gray-100">メニュー</a>
                        <a href="{{ route('reservation.create') }}" class="block px-4 py-2 hover:bg-gray-100">ご予約</a>
                        <a href="{{ route('access') }}" class="block px-4 py-2 hover:bg-gray-100">アクセス</a>
                    </div>
                </details>
            </div>
        </div>
    </header>

    {{-- メインコンテンツ --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- フッター --}}
    <footer class="bg-gray-800 text-gray-300 mt-12">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <div class="md:flex md:justify-between">
                <div>
                    <h3 class="text-white text-lg font-bold mb-2">Relaxation Salon</h3>
                    <p class="text-sm">心と体を癒すリラクゼーションサロン</p>
                </div>
                <div class="mt-4 md:mt-0 text-sm space-y-1">
                    <p>営業時間: 10:00 〜 21:00（最終受付 20:00）</p>
                    <p>定休日: 毎週火曜日</p>
                    <p>TEL: 03-1234-5678</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-6 pt-4 text-center text-xs">
                &copy; {{ date('Y') }} Relaxation Salon. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
