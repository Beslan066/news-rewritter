@extends('layouts.app')

@section('title', 'Площадки для публикации')

@section('content')
@php
    $user = auth()->user();
    $canTg = $user->canPublishTelegram();
    $canWeb = $user->canPublishWebsite();
@endphp

<div x-data="{
    type: '{{ $canTg ? 'telegram' : 'webhook' }}',
    showGuide: false,
    webhookUrl: '',
    authType: 'basic',
    authLogin: '',
    fields: [
        { name: 'title', source: 'title', static: '' },
        { name: 'content', source: 'body', static: '' },
        { name: 'status', source: 'static', static: 'publish' }
    ],
    applyPreset(cms) {
        if (cms === 'wp') {
            this.webhookUrl = 'https://vash-site.ru';
            this.authType = 'basic';
            this.fields = [
                { name: 'title', source: 'title', static: '' },
                { name: 'content', source: 'body', static: '' },
                { name: 'status', source: 'static', static: 'publish' }
            ];
        } else if (cms === 'bitrix') {
            this.webhookUrl = 'https://vash-site.ru';
            this.authType = 'header';
            this.authLogin = 'X-API-Key';
            this.fields = [
                { name: 'NAME', source: 'title', static: '' },
                { name: 'DETAIL_TEXT', source: 'body', static: '' },
                { name: 'ACTIVE', source: 'static', static: 'Y' }
            ];
        } else if (cms === 'custom') {
            this.webhookUrl = 'https://vash-site.ru';
            this.authType = 'header';
            this.authLogin = 'X-API-Key';
            this.fields = [
                { name: 'title', source: 'title', static: '' },
                { name: 'text', source: 'body', static: '' },
                { name: 'source_url', source: 'source_url', static: '' }
            ];
             } else if (cms === 'drupal') {
         this.webhookUrl = 'https://vash-site.ru';
         this.authType = 'basic';
         this.fields = [
             { name: 'type.0.target_id', source: 'static', static: 'article' },
             { name: 'title.0.value', source: 'title', static: '' },
             { name: 'body.0.value', source: 'body', static: '' },
             { name: 'body.0.format', source: 'static', static: 'basic_html' }
         ];
     }

    },
    addField() {
        this.fields.push({ name: '', source: 'static', static: '' });
    },
    removeField(index) {
        this.fields.splice(index, 1);
    }
}" class="space-y-6">

    <!-- Плашка по тарифам -->
    @if(!$canTg)
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 flex flex-wrap items-center justify-between gap-4">
            <div class="text-sm text-blue-900">
                Публикация в <strong>Telegram</strong> доступна с тарифа <strong>«Редакция»</strong>, а автовыгрузка на <strong>веб-сайты</strong> — на тарифе <strong>«Медиахолдинг»</strong>.
            </div>
            <a href="{{ route('billing.index') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg">
                Повысить тариф →
            </a>
        </div>
    @endif

    <!-- Форма подключения площадки -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-base font-bold text-slate-800">Подключить новую площадку</h2>
                <p class="text-xs text-slate-500 mt-0.5">Настройте канал или сайт один раз, чтобы отправлять туда готовые новости в один клик.</p>
            </div>
            <button type="button" x-on:click="showGuide = !showGuide"
                    class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-800 transition-colors">
                <span x-text="showGuide ? 'Скрыть инструкцию' : 'Как это настроить? (Инструкция)'"></span>
            </button>
        </div>

        <!-- Раскрывающаяся пошаговая инструкция -->
        <div x-show="showGuide" x-cloak class="mb-6 p-5 rounded-xl bg-slate-50 border border-slate-200 space-y-5 text-xs text-slate-700 leading-relaxed">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Инструкция для Telegram -->
                <div class="bg-white p-4 rounded-xl border border-slate-200/80 space-y-2">
                    <div class="font-bold text-sm text-slate-900">1. Подключение Telegram-канала</div>
                    <ol class="list-decimal pl-4 space-y-1.5 text-slate-600">
                        <li>Откройте в Telegram официального бота <strong>@BotFather</strong> и отправьте команду <code class="bg-slate-100 px-1 rounded">/newbot</code>.</li>
                        <li>Придумайте имя и юзернейм бота. В ответ вы получите <strong>Токен</strong> вида <code class="bg-slate-100 px-1 rounded">7123456789:AAH...</code> — вставьте его в поле «Токен бота».</li>
                        <li>Зайдите в ваш Telegram-канал -> <strong>Управление каналом -> Администраторы -> Добавить администратора</strong> и добавьте созданного бота (дайте право «Публикация сообщений»).</li>
                        <li>В поле «ID канала» укажите ссылку канала через <code class="bg-slate-100 px-1 rounded">@</code> (например, <code class="bg-slate-100 px-1 rounded">@ingush_news</code>). Если канал закрытый — укажите его цифровой ID (начинается с <code class="bg-slate-100 px-1 rounded">-100...</code>).</li>
                    </ol>
                </div>

                <!-- Инструкция для Сайта -->
                <div class="bg-white p-4 rounded-xl border border-slate-200/80 space-y-2">
                    <div class="font-bold text-sm text-slate-900">2. Подключение веб-сайта</div>
                    <p class="text-slate-600">При нажатии «Опубликовать» наш сервер отправит <strong>POST JSON-запрос</strong> на указанный вами адрес сайта.</p>
                    <ul class="list-disc pl-4 space-y-1.5 text-slate-600">
                        <li><strong>Для WordPress:</strong> ничего программировать не нужно. Нажмите пресет «WordPress», укажите адрес <code class="bg-slate-100 px-1 rounded">https://xn----7sbbf2b7bj7b.ru</code>, логин админа и <em>Пароль приложения</em> (создается в WP в разделе <em>Пользователи -> Профиль -> Пароли приложений</em>).</li>
                        <li><strong>Для Drupal (8 / 9 / 10 / 11):</strong> включите в админке Drupal встроенные модули <em>RESTful Web Services</em> и <em>HTTP Basic Authentication</em> (разрешите метод POST для материала <em>Article</em>). Нажмите пресет «Drupal», укажите адрес <code class="bg-slate-100 px-1 rounded">https://vash-site.ru</code>, логин и пароль пользователя с правом создания статей.</li>
                        <li><strong>Для самописного сайта / Битрикс / Laravel:</strong> создайте на своем сайте скрипт-обработчик, который принимает JSON и сохраняет новость в вашу базу, и укажите имена полей (<code class="bg-slate-100 px-1 rounded">name</code>) в конструкторе ниже.</li>
                    </ul>
                </div>
            </div>

            <!-- Пример PHP-скрипта для самописного сайта -->
            <div class="bg-slate-900 text-slate-200 p-4 rounded-xl overflow-x-auto">
                <div class="text-[11px] text-slate-400 mb-2">Пример готового PHP-файла <code class="text-white">import-news.php</code> для приема новостей на любом сайте:</div>
                <pre class="text-[11px] leading-relaxed font-mono">&lt;?php
$secret = $_SERVER['HTTP_X_API_KEY'] ?? '';
if ($secret !== 'ВАШ_СЕКРЕТНЫЙ_КЛЮЧ') { http_response_code(403); exit('Forbidden'); }

$data = json_decode(file_get_contents('php://input'), true);
$title = $data['title'] ?? ''; // Имя поля из конструктора
$text  = $data['text'] ?? '';  // Имя поля из конструктора
// Далее сохраняете $title и $text в базу данных вашего сайта
echo json_encode(['status' => 'ok']);</pre>
            </div>
        </div>
        <form action="{{ route('channels.store') }}" method="POST" autocomplete="off" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Название площадки (для вас)</label>
                    <input type="text" name="name" required placeholder="Например: Основной ТГ-канал или Портал новостей"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Куда будем публиковать?</label>
                    <select name="type" x-model="type" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="telegram">В Telegram-канал (от тарифа «Редакция»)</option>
                        <option value="webhook">На веб-сайт через API / Webhook (тариф «Медиахолдинг»)</option>
                    </select>
                </div>
            </div>

            <!-- Блок настроек для Telegram -->
            <div x-show="type === 'telegram'" class="space-y-4 pt-4 border-t border-slate-100">
                @if(!$canTg)
                    <div class="p-3 rounded-lg bg-red-50 border text-xs text-red-800">
                        Ваш текущий тариф ({{ $user->plan_name ?? 'не оплачен' }}) не включает публикацию в Telegram. Перейдите на тариф «Редакция» или «Медиахолдинг».
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Токен Telegram-бота</label>
                        <input type="text" name="tg_bot_token" autocomplete="off" placeholder="7123456789:AAHdqTcvCH1vGWJxfSeofSAs0K5PALDsaw"
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <p class="text-[11px] text-slate-500 mt-1">Выдается в Telegram при создании бота через <strong>@BotFather</strong>.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Адрес или ID канала</label>
                        <input type="text" name="tg_chat_id" autocomplete="off" placeholder="@my_news_channel или -1001234567890"
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <p class="text-[11px] text-slate-500 mt-1">Обязательно добавьте этого бота в <strong>администраторы</strong> вашего канала.</p>
                    </div>
                </div>
            </div>

            <!-- Блок настроек для Веб-сайта -->
            <div x-show="type === 'webhook'" x-cloak class="space-y-5 pt-4 border-t border-slate-100">
                @if(!$canWeb)
                    <div class="p-3 rounded-lg bg-red-50 border  text-xs text-red-800">
                        Интеграция с веб-сайтами доступна на тарифе <strong>«Медиахолдинг»</strong>.
                    </div>
                @endif

                <!-- Быстрые пресеты под популярные CMS -->
                <div class="flex flex-wrap items-center gap-2 bg-slate-50 p-3 rounded-xl border border-slate-200/80">
                    <span class="text-xs font-semibold text-slate-700 mr-1">Заполнить шаблон под CMS:</span>
                    <button type="button" x-on:click="applyPreset('wp')"
                            class="px-3 py-1.5 bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-300 rounded-lg text-xs font-medium transition-colors">
                        WordPress (REST API)
                    </button>
                    <button type="button" x-on:click="applyPreset('bitrix')"
                            class="px-3 py-1.5 bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-300 rounded-lg text-xs font-medium transition-colors">
                        1С-Битрикс
                    </button>
                    <button type="button" x-on:click="applyPreset('drupal')"
                         class="px-3 py-1.5 bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-300 rounded-lg text-xs font-medium transition-colors">
                     Drupal (REST API)
                    </button>
                    <button type="button" x-on:click="applyPreset('custom')"
                            class="px-3 py-1.5 bg-white hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-300 rounded-lg text-xs font-medium transition-colors">
                        Свой сайт / PHP-скрипт
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-6">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Адрес (URL) приема новостей на вашем сайте</label>
                        <input type="url" name="webhook_url" x-model="webhookUrl" autocomplete="off" placeholder="https://vash-site.ru"
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <p class="text-[11px] text-slate-500 mt-1">Ссылка на API вашей CMS или файл-приемник на вашем сервере.</p>
                    </div>

                    <div class="md:col-span-6">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Способ авторизации на сайте</label>
                        <select name="auth_type" x-model="authType" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                            <option value="basic">Логин и пароль приложения (для WordPress)</option>
                            <option value="header">Секретный ключ в заголовке (X-API-Key)</option>
                            <option value="bearer">Bearer Token (Authorization: Bearer ...)</option>
                            <option value="none">Без авторизации (если проверка внутри URL)</option>
                        </select>
                        <p class="text-[11px] text-slate-500 mt-1">Защищает ваш сайт от приема новостей от посторонних.</p>
                    </div>

                    <div x-show="authType === 'basic' || authType === 'header'" class="md:col-span-6">
                        <label class="block text-xs font-semibold text-slate-700 mb-1"
                               x-text="authType === 'basic' ? 'Логин пользователя сайта' : 'Название HTTP-заголовка'"></label>
                        <input type="text" name="auth_login" x-model="authLogin" autocomplete="off"
                               :placeholder="authType === 'basic' ? 'admin' : 'X-API-Key'"
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    </div>

                    <div x-show="authType !== 'none'" class="md:col-span-6">
                        <label class="block text-xs font-semibold text-slate-700 mb-1"
                               x-text="authType === 'basic' ? 'Пароль приложения (из настроек профиля CMS)' : 'Секретный ключ / Токен'"></label>
                        <input type="password" name="auth_secret" autocomplete="new-password" placeholder="Вставьте пароль или секретный ключ"
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    </div>
                </div>

                <!-- Конструктор полей name -> значение -->
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-xs font-bold text-slate-800">Какие поля и данные отправлять на сайт</h3>
                            <p class="text-[11px] text-slate-500">Слева укажите имя поля (<code class="text-slate-700">name</code>), которое ждет ваш сайт, справа — что в него положить.</p>
                        </div>
                        <button type="button" x-on:click="addField()" class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-lg">
                            + Добавить свое поле
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(field, index) in fields" :key="index">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center bg-white p-2.5 rounded-lg border border-slate-200">
                                <div class="sm:col-span-4">
                                    <input type="text" :name="'fields[' + index + '][name]'" x-model="field.name" placeholder="Имя поля (например: title)"
                                           class="w-full rounded border-slate-300 text-xs py-1.5 focus:border-blue-600 focus:ring-blue-600">
                                </div>

                                <div class="sm:col-span-4">
                                    <select :name="'fields[' + index + '][source]'" x-model="field.source"
                                            class="w-full rounded border-slate-300 text-xs py-1.5 focus:border-blue-600 focus:ring-blue-600">
                                        <option value="title">Заголовок новости</option>
                                        <option value="body">Основной текст новости</option>
                                        <option value="full_text">Заголовок + текст вместе</option>
                                        <option value="image_url">Ссылка на прикрепленное фото (URL)</option>
                                        <option value="source_url">Ссылка на первоисточник</option>
                                        <option value="source_name">Название источника</option>
                                        <option value="static">Свое постоянное значение</option>
                                    </select>
                                </div>

                                <div class="sm:col-span-3">
                                    <input type="text" x-show="field.source === 'static'" :name="'fields[' + index + '][static]'" x-model="field.static" placeholder="Значение..."
                                           class="w-full rounded border-slate-300 text-xs py-1.5 focus:border-blue-600 focus:ring-blue-600">
                                    <span x-show="field.source !== 'static'" class="text-[11px] text-slate-400 pl-1">Подставится автоматически</span>
                                </div>

                                <div class="sm:col-span-1 text-right">
                                    <button type="button" x-on:click="removeField(index)" class="text-slate-400 hover:text-red-600 text-xs px-2 py-1" title="Удалить поле">✕</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm">
                    Сохранить площадку
                </button>
            </div>
        </form>
    </div>

        <!-- Список подключенных площадок -->
    <div class="space-y-3">
        @forelse($channels as $channel)
            <div x-data="{
                editing: false,
                authType: '{{ $channel->auth_type ?? 'none' }}',
                fields: @js($channel->field_mapping ?? []),
                addField() {
                    this.fields.push({ name: '', source: 'static', static: '' });
                },
                removeField(index) {
                    this.fields.splice(index, 1);
                }
            }" class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="font-bold text-slate-900">{{ $channel->name }}</span>
                            <span class="px-2 py-0.5 text-[11px] font-medium rounded bg-blue-50 text-blue-700">
                                {{ $channel->type === 'telegram' ? 'Telegram' : 'Веб-сайт (API)' }}
                            </span>
                        </div>

                        <div class="text-xs text-slate-500 mt-1">
                            @if($channel->type === 'telegram')
                                Канал: <strong class="text-slate-700">{{ $channel->tg_chat_id }}</strong>
                            @else
                                URL: <span class="text-slate-700">{{ $channel->webhook_url }}</span> • Полей настроено: <strong class="text-slate-700">{{ count($channel->field_mapping ?? []) }}</strong>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3 text-xs">
                        <button type="button" x-on:click="editing = !editing"
                                class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium transition-colors">
                            <span x-text="editing ? 'Закрыть' : 'Редактировать'"></span>
                        </button>

                        <form action="{{ route('channels.destroy', $channel) }}" method="POST" onsubmit="return confirm('Удалить эту площадку?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-red-600 font-medium px-2 py-1.5 transition-colors">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Выдвижная форма редактирования площадки -->
                <form x-show="editing" x-cloak action="{{ route('channels.update', $channel) }}" method="POST" autocomplete="off"
                      class="mt-4 pt-4 border-t border-slate-100 space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="type" value="{{ $channel->type }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Название площадки</label>
                            <input type="text" name="name" value="{{ $channel->name }}" required
                                   class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                        </div>

                        @if($channel->type === 'telegram')
                            <div>
                                <label class="block text-[11px] font-medium text-slate-600 mb-1">Адрес или ID канала</label>
                                <input type="text" name="tg_chat_id" value="{{ $channel->tg_chat_id }}" required
                                       class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-[11px] font-medium text-slate-600 mb-1">Новый токен бота (оставьте пустым, чтобы сохранить текущий)</label>
                                <input type="text" name="tg_bot_token" autocomplete="off" placeholder="Введите новый токен только если перевыпустили его в @BotFather"
                                       class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                            </div>
                        @else
                            <div>
                                <label class="block text-[11px] font-medium text-slate-600 mb-1">URL приема новостей</label>
                                <input type="url" name="webhook_url" value="{{ $channel->webhook_url }}" required
                                       class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-slate-600 mb-1">Авторизация</label>
                                <select name="auth_type" x-model="authType" class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                                    <option value="basic">Логин и пароль приложения</option>
                                    <option value="header">Секретный ключ в заголовке (X-API-Key)</option>
                                    <option value="bearer">Bearer Token</option>
                                    <option value="none">Без авторизации</option>
                                </select>
                            </div>

                            <div x-show="authType === 'basic' || authType === 'header'">
                                <label class="block text-[11px] font-medium text-slate-600 mb-1">Логин / Имя заголовка</label>
                                <input type="text" name="auth_login" value="{{ $channel->auth_login }}"
                                       class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <div x-show="authType !== 'none'" class="md:col-span-2">
                                <label class="block text-[11px] font-medium text-slate-600 mb-1">Новый пароль / токен (оставьте пустым, чтобы не менять)</label>
                                <input type="password" name="auth_secret" autocomplete="new-password" placeholder="••••••••••••"
                                       class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <!-- Редактирование JSON-полей -->
                            <div class="md:col-span-2 bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-700">Поля отправки (POST JSON)</span>
                                    <button type="button" x-on:click="addField()" class="px-2.5 py-1 bg-white border border-slate-300 rounded text-[11px] font-semibold text-slate-700">
                                        + Добавить поле
                                    </button>
                                </div>

                                <template x-for="(field, index) in fields" :key="index">
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center bg-white p-2 rounded-lg border border-slate-200">
                                        <div class="sm:col-span-4">
                                            <input type="text" :name="'fields[' + index + '][name]'" x-model="field.name" placeholder="name"
                                                   class="w-full rounded border-slate-300 text-xs py-1">
                                        </div>
                                        <div class="sm:col-span-4">
                                            <select :name="'fields[' + index + '][source]'" x-model="field.source" class="w-full rounded border-slate-300 text-xs py-1">
                                                <option value="title">Заголовок новости</option>
                                                <option value="body">Основной текст новости</option>
                                                <option value="full_text">Заголовок + текст</option>
                                                <option value="source_url">Ссылка на источник</option>
                                                <option value="source_name">Название источника</option>
                                                <option value="static">Постоянное значение</option>
                                            </select>
                                        </div>
                                        <div class="sm:col-span-3">
                                            <input type="text" x-show="field.source === 'static'" :name="'fields[' + index + '][static]'" x-model="field.static" placeholder="Значение"
                                                   class="w-full rounded border-slate-300 text-xs py-1">
                                            <span x-show="field.source !== 'static'" class="text-[11px] text-slate-400">Авто</span>
                                        </div>
                                        <div class="sm:col-span-1 text-right">
                                            <button type="button" x-on:click="removeField(index)" class="text-slate-400 hover:text-red-600 text-xs px-1.5">✕</button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" x-on:click="editing = false" class="px-3 py-1.5 text-xs text-slate-500 hover:text-slate-800">
                            Отмена
                        </button>
                        <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg">
                            Сохранить изменения
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 border-dashed p-10 text-center text-sm text-slate-500">
                У вас пока нет подключенных площадок для автопубликации.
            </div>
        @endforelse
    </div>
</div>
@endsection
