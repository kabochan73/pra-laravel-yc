@extends('layouts.app')

@section('title', 'メニュー')

@section('content')
    <section class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-center mb-4">施術メニュー</h1>
        <p class="text-center text-gray-600 mb-12">お客様のお悩みに合わせてお選びください。</p>

        <div class="grid md:grid-cols-2 gap-6">
            @foreach ($menus as $menu)
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-3">
                        <h2 class="text-xl font-bold text-teal-700">{{ $menu->name }}</h2>
                        <span class="text-xl font-bold text-gray-800">&yen;{{ number_format($menu->price) }}</span>
                    </div>
                    <p class="text-gray-600 mb-4">{{ $menu->description }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">所要時間: {{ $menu->duration }}分</span>
                        <a href="{{ route('reservation.create', ['menu_id' => $menu->id]) }}" class="text-sm bg-teal-700 text-white px-4 py-2 rounded hover:bg-teal-800 transition">このメニューで予約</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
