@extends('layouts.public')

@section('title', 'Новости и обновления платформы ЛентаИИ')
@section('description', 'Официальные новости, релизы и обновления сервиса мониторинга и ИИ-редактуры новостей ЛентаИИ от ООО «ИНГТЕХ».')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 space-y-8">
    <div>
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 mt-1">
            Новости «ЛентаИИ»
        </h1>
    </div>

    <div class="space-y-6">
        @foreach($posts as $post)
            <article class="bg-white rounded-2xl border border-slate-200/80 p-7 shadow-sm hover:border-blue-300 transition-colors">
                <div class="flex items-center gap-3 text-xs text-slate-500 mb-3">
                    <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold">{{ $post['category'] }}</span>
                    <time datetime="{{ $post['iso_date'] }}">{{ $post['published_at'] }}</time>
                    <span>•</span>
                    <span>Время чтения: {{ $post['read_time'] }}</span>
                </div>

                <h2 class="text-xl font-bold text-slate-900 leading-snug">
                    <a href="{{ route('news.show', $post['slug']) }}" class="hover:text-blue-700 transition-colors">
                        {{ $post['title'] }}
                    </a>
                </h2>

                <p class="mt-3 text-base text-slate-600 leading-relaxed">
                    {{ $post['excerpt'] }}
                </p>

                <div class="mt-5">
                    <a href="{{ route('news.show', $post['slug']) }}" class="inline-flex items-center text-sm font-semibold text-blue-700 hover:text-blue-800">
                        Читать полностью →
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
