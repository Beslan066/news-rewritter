<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProtectAuthFromBots
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post')) {
            // 1. Проверка ловушки (Honeypot): поле должно оставаться пустым
            if ($request->filled('website_url')) {
                abort(422, 'Запрос отклонен системой защиты от спама.');
            }

            // 2. Проверка времени заполнения (человек не заполнит форму быстрее 2 секунд)
            $loadedAt = (int) $request->input('_form_loaded_at', 0);
            if ($loadedAt > 0 && (time() - $loadedAt) < 2) {
                return back()->withErrors([
                    'email' => 'Слишком быстрая отправка формы. Пожалуйста, повторите попытку.',
                ])->withInput();
            }
        }

        return $next($request);
    }
}
