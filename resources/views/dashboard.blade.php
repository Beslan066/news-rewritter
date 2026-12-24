@extends('layouts.app')

@section('title', 'Лента новостей')

@section('content')
<div>
    <!-- Верхняя панель: фильтры, поиск и кнопка сбора новостей -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <select name="status" onchange="this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm text-slate-700 py-2 pl-3 pr-8 focus:border-blue-600 focus:ring-blue-600">
                <option value="">Все статусы</option>
                <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>Новые (исходники)</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Готовые рерайты</option>
            </select>

            <select name="source_id" onchange="this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm text-slate-700 py-2 pl-3 pr-8 focus:border-blue-600 focus:ring-blue-600">
                <option value="">Все источники ({{ $sources->count() }})</option>
                @foreach($sources as $src)
                    <option value="{{ $src->id }}" {{ request('source_id') == $src->id ? 'selected' : '' }}>
                        {{ $src->name }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2 flex-1 max-w-sm">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Поиск по новостям..."
                       class="w-full rounded-lg border-slate-300 text-sm py-2 px-3 focus:border-blue-600 focus:ring-blue-600">
                <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition-colors">
                    Найти
                </button>
                @if(request('search') || request('source_id') || request('status'))
                    <a href="{{ route('dashboard') }}" class="px-2.5 py-2 text-slate-400 hover:text-slate-700 text-sm" title="Сбросить">✕</a>
                @endif
            </div>
        </form>

        <form action="{{ route('sources.parse-now') }}" method="POST">
            @csrf
            <button type="submit"
                    @if(!auth()->user()->hasActiveSubscription()) disabled @endif
                    class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors shadow-sm {{ auth()->user()->hasActiveSubscription() ? 'bg-slate-900 hover:bg-slate-800 text-white' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Запустить парсинг
            </button>
        </form>
    </div>

    <!-- Список карточек новостей -->
    @forelse($articles as $article)
        @php
            $lines = explode("\n", trim((string) $article->rewritten_text), 2);
            $generatedTitle = trim($lines[0] ?? '');
            $generatedBody = trim($lines[1] ?? '');
        @endphp

        <div x-data="{ showOriginal: false, editing: false, copied: false }" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
            
            <!-- Шапка карточки -->
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 mb-4">
                <div class="flex items-center gap-2">
                    <span class="font-semibold text-blue-600">{{ $article->source->name ?? 'Источник' }}</span>
                    <span>•</span>
                    <span>{{ $article->created_at->format('d.m.Y H:i') }}</span>

                    @if($article->status === 'new')
                        <span>•</span>
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-medium">Исходник</span>
                    @elseif($article->status === 'completed')
                        <span>•</span>
                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-medium">Готово</span>
                        <span>•</span>
                        <span>Токенов: {{ $article->tokens_used }}</span>
                        <span>•</span>
                        <span>{{ mb_strlen($article->rewritten_text) }} симв.</span>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ $article->original_url }}" target="_blank" class="hover:text-blue-600 transition-colors">Оригинал ↗</a>
                    @if($article->status === 'completed')
                        <button type="button" x-on:click="showOriginal = !showOriginal" class="text-slate-600 hover:text-slate-900 font-medium">
                            <span x-text="showOriginal ? 'Скрыть исходник' : 'Сравнить с исходником'"></span>
                        </button>
                    @endif
                </div>
            </div>
            <!-- Основной текст карточки -->
            @if($article->status === 'completed')
                <div x-show="!editing" class="mb-5" id="article-text-{{ $article->id }}">
                    @if($generatedBody)
                        <h3 class="text-base font-bold text-slate-900 mb-2.5 leading-snug">{{ $generatedTitle }}</h3>
                        <div class="text-slate-700 text-sm leading-relaxed whitespace-pre-line">{{ $generatedBody }}</div>
                    @else
                        <div class="text-slate-800 text-sm leading-relaxed whitespace-pre-line">{{ $article->rewritten_text }}</div>
                    @endif
                </div>

                <!-- Форма быстрого редактирования -->
                <form x-show="editing" x-cloak action="{{ route('articles.update', $article) }}" method="POST" class="mb-5">
                    @csrf
                    @method('PATCH')
                    <textarea name="rewritten_text" rows="7"
                              class="w-full rounded-lg border-slate-300 text-sm text-slate-800 leading-relaxed focus:border-blue-600 focus:ring-blue-600 mb-3">{{ $article->rewritten_text }}</textarea>
                    <div class="flex justify-end gap-2">
                        <button type="button" x-on:click="editing = false" class="px-3 py-1.5 text-xs font-medium text-slate-500 hover:text-slate-800">Отмена</button>
                        <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg">Сохранить</button>
                    </div>
                </form>

                <!-- Мгновенная загрузка/удаление фото без перезагрузки страницы -->
                <div x-data="{
                    imageUrl: @js($article->image_url),
                    uploading: false,
                    async upload(event) {
                        const file = event.target.files[0];
                        if (!file) return;
                        this.uploading = true;
                        const formData = new FormData();
                        formData.append('image', file);
                        try {
                            const res = await fetch('{{ route('articles.image.upload', $article) }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: formData
                            });
                            const data = await res.json();
                            if (res.ok && data.ok) {
                                this.imageUrl = data.image_url;
                            } else {
                                alert(data.message || 'Ошибка загрузки фото (макс. 5 МБ, JPG/PNG/WebP)');
                            }
                        } catch (e) {
                            alert('Сетевая ошибка при загрузке файла.');
                        } finally {
                            this.uploading = false;
                            event.target.value = '';
                        }
                    },
                    async remove() {
                        this.uploading = true;
                        try {
                            const res = await fetch('{{ route('articles.image.delete', $article) }}', {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            });
                            if (res.ok) this.imageUrl = null;
                        } finally {
                            this.uploading = false;
                        }
                    }
                }" class="mb-5 pt-3 border-t border-slate-100">

                    <!-- Если фото прикреплено -->
                    <template x-if="imageUrl">
                        <div class="flex items-center gap-4 bg-slate-50 p-2.5 rounded-xl border border-slate-200/80 w-fit">
                            <img :src="imageUrl" alt="Фото к посту" class="w-16 h-16 object-cover rounded-lg border border-slate-200">
                            <div class="text-xs">
                                <div class="font-semibold text-slate-800">Фото прикреплено</div>
                                <div class="text-slate-500 mb-1.5">Уйдет в Telegram и на сайт</div>
                                <button type="button" x-on:click="remove()" :disabled="uploading" class="text-red-600 hover:underline font-medium">
                                    <span x-text="uploading ? 'Удаление...' : 'Удалить фото'"></span>
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- Если фото еще не прикреплено -->
                    <template x-if="!imageUrl">
                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 text-xs font-medium text-slate-600 cursor-pointer transition-colors">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span x-text="uploading ? 'Загрузка фото...' : 'Прикрепить фото (JPG, PNG, WebP)'"></span>
                            <input type="file" accept="image/jpeg,image/png,image/webp" x-on:change="upload($event)" :disabled="uploading" class="hidden">
                        </label>
                    </template>
                </div>



            @elseif($article->status === 'new')
                <div class="mb-5">
                    <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug">{{ $article->original_title }}</h3>
                    <div class="text-slate-600 text-sm leading-relaxed whitespace-pre-line">{{ Str::limit($article->original_text, 600) }}</div>
                </div>

            @elseif($article->status === 'pending')
                <div class="mb-5">
                    <div class="text-xs font-semibold text-red-700 bg-ambreder-50 px-3 py-1.5 rounded-lg inline-block mb-2">Нейросеть переписывает текст...</div>
                    <h3 class="text-base font-bold text-slate-800">{{ $article->original_title }}</h3>
                </div>

            @else
                <div class="mb-5">
                    <div class="text-xs font-semibold text-red-700 bg-red-50 px-3 py-1.5 rounded-lg inline-block mb-2">Ошибка генерации</div>
                    <h3 class="text-base font-bold text-slate-800">{{ $article->original_title }}</h3>
                </div>
            @endif

            <!-- Исходный текст под спойлером -->
            @if($article->status === 'completed')
                <div x-show="showOriginal" x-cloak class="mb-5 p-4 bg-slate-50 rounded-lg border border-slate-200/80 text-xs text-slate-600">
                    <div class="font-semibold text-slate-800 mb-1.5">{{ $article->original_title }}</div>
                    <div class="whitespace-pre-line leading-relaxed">{{ $article->original_text }}</div>
                </div>
            @endif

            <!-- Отметки о совершенных публикациях -->
            @if(!empty($article->published_logs))
                <div class="mb-4 flex flex-wrap items-center gap-2">
                    @foreach($article->published_logs as $log)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-xs font-medium text-emerald-800">
                            ✓ Опубликовано: <strong class="mx-1">{{ $log['channel'] }}</strong> ({{ $log['at'] }})
                        </span>
                    @endforeach
                </div>
            @endif

            <!-- Нижняя панель кнопок -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <div class="flex items-center gap-4 text-xs">
                    @if($article->status === 'completed')
                        <button type="button" x-on:click="editing = !editing" class="text-slate-500 hover:text-slate-900 font-medium transition-colors">
                            <span x-text="editing ? 'Закрыть редактор' : 'Редактировать'"></span>
                        </button>

                        <form action="{{ route('articles.regenerate', $article) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-slate-500 hover:text-blue-600 font-medium transition-colors">Перегенерировать</button>
                        </form>
                    @endif

                    <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Удалить новость?');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-slate-400 hover:text-red-600 transition-colors">Удалить</button>
                    </form>
                </div>

                    @if($article->status === 'completed')
                    <div class="flex flex-wrap items-center gap-2">
                        @if($channels->isNotEmpty())
                            <form action="{{ route('articles.publish', $article) }}" method="POST" class="inline-flex items-center gap-1.5">
                                @csrf
                                <select name="channel_id" class="rounded-lg border-slate-300 text-xs py-2 pl-2.5 pr-7 text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                                    @foreach($channels as $ch)
                                        <option value="{{ $ch->id }}">{{ $ch->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors shadow-sm">
                                    Опубликовать
                                </button>
                            </form>
                        @endif

                        <button type="button"
                                x-on:click="navigator.clipboard.writeText(document.getElementById('article-text-{{ $article->id }}').innerText); copied = true; setTimeout(() => copied = false, 2000)"
                                class="inline-flex items-center px-4 py-2 rounded-lg text-xs font-medium transition-colors"
                                :class="copied ? 'bg-emerald-600 text-white' : 'bg-slate-900 text-white hover:bg-slate-800'">
                            <span x-text="copied ? '✓ Скопировано' : 'Копировать пост'"></span>
                        </button>
                    </div>
                                @elseif(in_array($article->status, ['new', 'failed']))
                    <form action="{{ route('articles.regenerate', $article) }}" method="POST">
                        @csrf
                        <button type="submit"
                                @if(!auth()->user()->hasActiveSubscription()) disabled @endif
                                class="inline-flex items-center px-4 py-2 rounded-lg text-xs font-semibold transition-colors shadow-sm {{ auth()->user()->hasActiveSubscription() ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
                            Сделать рерайт
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty

        <div class="bg-white rounded-xl border border-slate-200 border-dashed p-12 text-center">
            <h3 class="text-sm font-semibold text-slate-800 mb-1">Лента пока пуста</h3>
            <p class="text-sm text-slate-500 mb-4">Добавьте источники или нажмите кнопку «Запустить парсинг» сверху.</p>
            <a href="{{ route('sources.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Перейти к источникам
            </a>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
</div>
@endsection
