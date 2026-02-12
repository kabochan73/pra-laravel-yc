@extends('layouts.app')

@section('title', 'トップ')

@section('content')
    {{-- ヒーロー --}}
    <section class="bg-teal-700 text-white">
        <div class="max-w-6xl mx-auto px-4 py-24 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">心と体に、やすらぎの時間を。</h1>
            <p class="text-lg md:text-xl mb-8 text-teal-100">日々の疲れを癒す、上質なリラクゼーション体験をお届けします。</p>
            <a href="{{ route('reservation.create') }}" class="inline-block bg-white text-teal-700 font-bold px-8 py-3 rounded-full hover:bg-teal-50 transition">ご予約はこちら</a>
        </div>
    </section>

    {{-- サロン紹介 --}}
    <section class="max-w-6xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center mb-8">サロンについて</h2>
        <p class="text-center text-gray-600 max-w-2xl mx-auto leading-relaxed">
            当サロンは、お一人おひとりに合わせたオーダーメイドの施術を提供するリラクゼーションサロンです。
            経験豊富なスタッフが、お客様の心身の状態に寄り添い、最適なケアをご提案いたします。
            忙しい毎日から離れ、穏やかなひとときをお過ごしください。
        </p>
    </section>

    {{-- 特徴 --}}
    <section class="bg-white py-16">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">3つの特徴</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">1</div>
                    <h3 class="text-xl font-bold mb-3">丁寧なカウンセリング</h3>
                    <p class="text-gray-600">施術前にしっかりとお話を伺い、お客様のお悩みや体調に合わせた最適な施術プランをご提案します。</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">2</div>
                    <h3 class="text-xl font-bold mb-3">確かな技術</h3>
                    <p class="text-gray-600">経験豊富なスタッフが、一つひとつの手技にこだわり、質の高い施術をお届けします。</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">3</div>
                    <h3 class="text-xl font-bold mb-3">くつろぎの空間</h3>
                    <p class="text-gray-600">落ち着いた照明とアロマの香りに包まれた空間で、日常を忘れてリラックスしていただけます。</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="max-w-6xl mx-auto px-4 py-16 text-center">
        <h2 class="text-2xl font-bold mb-4">ご予約お待ちしております</h2>
        <p class="text-gray-600 mb-6">お気軽にオンライン予約をご利用ください。</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('reservation.create') }}" class="bg-teal-700 text-white px-8 py-3 rounded-full font-bold hover:bg-teal-800 transition">オンライン予約</a>
            <a href="{{ route('menu') }}" class="border-2 border-teal-700 text-teal-700 px-8 py-3 rounded-full font-bold hover:bg-teal-50 transition">メニューを見る</a>
        </div>
    </section>
@endsection
