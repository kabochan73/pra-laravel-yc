@extends('layouts.app')

@section('title', '予約完了')

@section('content')
    <section class="max-w-2xl mx-auto px-4 py-24 text-center">
        <div class="bg-white rounded-lg shadow p-12">
            <div class="w-20 h-20 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="text-3xl font-bold mb-4">ご予約ありがとうございます</h1>
            <p class="text-gray-600 mb-2">ご予約を承りました。</p>
            <p class="text-gray-600 mb-8">確認のご連絡をメールにてお送りいたしますので、しばらくお待ちください。</p>
            <a href="{{ route('top') }}" class="inline-block bg-teal-700 text-white font-bold px-8 py-3 rounded-full hover:bg-teal-800 transition">トップページに戻る</a>
        </div>
    </section>
@endsection
