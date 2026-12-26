@extends('layouts.public')

@section('title', $post['title'] . ' — ЛентаИИ')
@section('description', $post['excerpt'])
@section('og_type', 'article')

@push('schema')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "NewsArticle",
    "headline": "{{ $post['title'] }}",
    "description": "{{ $post['excerpt'] }}",
    "datePublished": "{{ $post['iso_date'] }}",
    "author": {
        "@@type": "Organization",
        "name": "ЛентаИИ (ООО «ИНГТЕХ»)"
    },
    "publisher": {
        "@@type": "Organization",
        "name": "ООО «ИНГТЕХ»"
    }
}
</script>
@endpush

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
    <nav aria-label="Хлебные крошки" class="flex items-center gap-2 text-xs text-slate-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-700">Главная</a>
        <span>/</span>
        <a href="{{ route('news.index') }}" class="hover:text-blue-700">Новости</a>
        <span>/</span>
        <span class="text-slate-400 truncate max-w-xs">{{ $post['title'] }}</span>
    </nav>

    <article class="bg-white rounded-2xl border border-slate-200/80 p-7 sm:p-10 shadow-sm">
        <div class="flex items-center gap-3 text-xs text-slate-500 mb-4">
            <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold">{{ $post['category'] }}</span>
            <time datetime="{{ $post['iso_date'] }}">{{ $post['published_at'] }}</time>
            <span>•</span>
            <span>Редакция «ЛентаИИ»</span>
        </div>

        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 leading-tight mb-6">
            {{ $post['title'] }}
        </h1>

        <div class="space-y-4 text-base text-slate-700 leading-relaxed">
            @foreach($post['content'] as $paragraph)
                @if(str_starts_with($paragraph, '«'))
                    <blockquote class="my-6 p-5 rounded-xl bg-blue-50/50 border-l-4 border-blue-600 text-slate-800 italic">
                        {{ $paragraph }}
                    </blockquote>
                @else
                    <p>{{ $paragraph }}</p>
                @endif
            @endforeach
        </div>

        <div class="mt-10 pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('news.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                ← Все новости
            </a>
            <a href="{{ route('register') }}" class="inline-flex items-center px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold rounded-xl transition-colors">
                Попробовать ЛентаИИ
            </a>
        </div>
    </article>
</div>
@endsection
