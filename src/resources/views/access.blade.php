@extends('layouts.app')

@section('title', 'アクセス')

@section('content')
    <section class="max-w-4xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-center mb-12">アクセス</h1>

        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-xl font-bold mb-6 text-teal-700">サロン情報</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-bold text-gray-500">住所</dt>
                        <dd class="mt-1">〒100-0001<br>東京都千代田区千代田1-1-1<br>サンプルビル 3F</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-bold text-gray-500">電話番号</dt>
                        <dd class="mt-1">03-1234-5678</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-bold text-gray-500">営業時間</dt>
                        <dd class="mt-1">10:00 〜 21:00（最終受付 20:00）</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-bold text-gray-500">定休日</dt>
                        <dd class="mt-1">毎週火曜日</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-bold text-gray-500">アクセス</dt>
                        <dd class="mt-1">東京メトロ 大手町駅 C13b出口より徒歩3分</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-xl font-bold mb-6 text-teal-700">ご予約について</h2>
                <div class="space-y-4 text-gray-600">
                    <p>ご予約はオンラインまたはお電話にて承っております。</p>
                    <p>当日のご予約も空きがあればお受けしておりますので、お気軽にお問い合わせください。</p>
                    <a href="{{ route('reservation.create') }}" class="inline-block mt-4 bg-teal-700 text-white font-bold px-6 py-2 rounded hover:bg-teal-800 transition">オンライン予約</a>
                </div>
            </div>
        </div>

        {{-- Google Map --}}
        <div class="bg-white rounded-lg shadow p-4">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3240.828030267722!2d139.7528824!3d35.6852461!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188c0d02d8064d%3A0xd11a5f0b379e6db7!2z55qH5bGF!5e0!3m2!1sja!2sjp!4v1234567890"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="rounded">
            </iframe>
        </div>
    </section>
@endsection
