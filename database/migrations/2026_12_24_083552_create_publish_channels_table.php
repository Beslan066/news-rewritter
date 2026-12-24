<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('publish_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // Название площадки (например: "ТГ-канал Ингушетия" или "Портал Сердало")
            $table->string('type'); // telegram или webhook (сайт)
            
            // Поля для Telegram
            $table->string('tg_bot_token')->nullable();
            $table->string('tg_chat_id')->nullable();

            // Поля для сайта (API / Webhook)
            $table->string('webhook_url')->nullable();
            $table->string('auth_type')->default('none'); // none, bearer, basic, header
            $table->string('auth_login')->nullable(); // Логин или имя заголовка (например X-API-Key)
            $table->text('auth_secret')->nullable(); // Пароль или токен (будет шифроваться в БД!)
            $table->json('field_mapping')->nullable(); // Конструктор полей: [['name' => 'title', 'source' => 'title', 'static' => ''], ...]

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publish_channels');
    }
};
