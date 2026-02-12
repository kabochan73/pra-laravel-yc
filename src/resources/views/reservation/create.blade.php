@extends('layouts.app')

@section('title', 'ご予約')

@section('content')
    <section class="max-w-2xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-center mb-4">ご予約</h1>
        <p class="text-center text-gray-600 mb-8">以下のフォームに必要事項をご入力ください。</p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded p-4 mb-6">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reservation.store') }}" method="POST" class="bg-white rounded-lg shadow p-8 space-y-6">
            @csrf

            {{-- メニュー選択 --}}
            <div>
                <label for="menu_id" class="block text-sm font-bold mb-2">施術メニュー <span class="text-red-500">*</span></label>
                <select name="menu_id" id="menu_id" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <option value="">選択してください</option>
                    @foreach ($menus as $menu)
                        <option value="{{ $menu->id }}" {{ old('menu_id', request('menu_id')) == $menu->id ? 'selected' : '' }}>
                            {{ $menu->name }}（{{ $menu->duration }}分 / &yen;{{ number_format($menu->price) }}）
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 予約日 --}}
            <div>
                <label for="date" class="block text-sm font-bold mb-2">ご希望日 <span class="text-red-500">*</span></label>
                <input type="date" name="date" id="date" value="{{ old('date') }}" required min="{{ date('Y-m-d') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            {{-- 予約時間 --}}
            <div>
                <label for="time" class="block text-sm font-bold mb-2">ご希望時間 <span class="text-red-500">*</span></label>
                <select name="time" id="time" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <option value="">選択してください</option>
                    @for ($h = 10; $h <= 20; $h++)
                        <option value="{{ sprintf('%02d:00', $h) }}" {{ old('time') === sprintf('%02d:00', $h) ? 'selected' : '' }}>{{ sprintf('%02d:00', $h) }}</option>
                        @if ($h < 20)
                            <option value="{{ sprintf('%02d:30', $h) }}" {{ old('time') === sprintf('%02d:30', $h) ? 'selected' : '' }}>{{ sprintf('%02d:30', $h) }}</option>
                        @endif
                    @endfor
                </select>
            </div>

            {{-- お名前 --}}
            <div>
                <label for="name" class="block text-sm font-bold mb-2">お名前 <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="山田 太郎" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            {{-- メールアドレス --}}
            <div>
                <label for="email" class="block text-sm font-bold mb-2">メールアドレス <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="example@email.com" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            {{-- 電話番号 --}}
            <div>
                <label for="phone" class="block text-sm font-bold mb-2">電話番号 <span class="text-red-500">*</span></label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required placeholder="090-1234-5678" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            {{-- 備考 --}}
            <div>
                <label for="message" class="block text-sm font-bold mb-2">備考・ご要望</label>
                <textarea name="message" id="message" rows="4" placeholder="気になる症状やご要望があればご記入ください" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-teal-700 text-white font-bold py-3 rounded hover:bg-teal-800 transition">予約を確定する</button>
        </form>
    </section>
@endsection
