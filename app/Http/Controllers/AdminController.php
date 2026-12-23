<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Payment;
use App\Models\Source;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = $this->collectStats();
        $plans = BillingController::getPlans();

        return view('admin.dashboard', compact('stats', 'plans'));
    }

    /**
     * JSON-эндпоинт для обновления дашборда в реальном времени (раз в 10 сек)
     */
    public function liveStats()
    {
        return response()->json($this->collectStats());
    }

        protected function collectStats(): array
    {
        $activeSubsCount = User::where('is_active', true)
            ->where('token_balance', '>=', 500)
            ->whereNotNull('subscription_ends_at')
            ->where('subscription_ends_at', '>', now())
            ->count();

        $totalUsers = User::count();

        // Собираем данные для графика выручки за последние 7 дней
        $chart7d = [];
        $maxDayRevenue = 1;
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $sum = (int) Payment::where('status', 'paid')->whereDate('created_at', $date->toDateString())->sum('amount');
            if ($sum > $maxDayRevenue) {
                $maxDayRevenue = $sum;
            }
            $chart7d[] = [
                'day' => $date->translatedFormat('d M'),
                'amount' => $sum,
            ];
        }

        // Вычисляем высоту столбцов в % (минимум 8%, чтобы нулевые дни были видны)
        foreach ($chart7d as &$item) {
            $item['percent'] = $item['amount'] > 0
                ? max(12, (int) round(($item['amount'] / $maxDayRevenue) * 100))
                : 8;
        }

        return [
            'total_users' => $totalUsers,
            'active_subs' => $activeSubsCount,
            'unpaid_users' => max(0, $totalUsers - $activeSubsCount),
            'conversion_rate' => $totalUsers > 0 ? round(($activeSubsCount / $totalUsers) * 100) : 0,
            'revenue_today' => (int) Payment::where('status', 'paid')->whereDate('created_at', today())->sum('amount'),
            'revenue_month' => (int) Payment::where('status', 'paid')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount'),
            'revenue_total' => (int) Payment::where('status', 'paid')->sum('amount'),
            'tokens_remaining' => (int) User::sum('token_balance'),
            'tokens_spent' => (int) Article::where('status', 'completed')->sum('tokens_used'),
            'articles_total' => Article::count(),
            'articles_rewritten' => Article::where('status', 'completed')->count(),
            'sources_total' => Source::count(),
            'updated_at' => now()->format('H:i:s'),
            'chart_7d' => $chart7d,
            'recent_payments' => Payment::with('user')
                ->where('status', 'paid')
                ->latest()
                ->take(5)
                ->get()
                ->map(fn($p) => [
                    'id' => $p->id,
                    'user_name' => $p->user->name ?? 'Удален',
                    'plan_code' => $p->plan_code,
                    'months' => $p->months ?? 1,
                    'amount' => number_format($p->amount, 0, '.', ' '),
                    'time' => $p->created_at->format('H:i'),
                ]),
            'recent_users' => User::latest()
                ->take(5)
                ->get()
                ->map(fn($u) => [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'plan' => $u->hasActiveSubscription() ? ($u->plan_name ?? 'Активен') : 'Без тарифа',
                    'is_active_sub' => $u->hasActiveSubscription(),
                    'time' => $u->created_at->format('d.m H:i'),
                ]),
        ];
    }



    public function users(Request $request)
    {
        $query = User::withCount(['sources', 'articles'])->latest();

        if ($request->filled('search')) {
            $s = trim($request->input('search'));
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        if ($request->input('filter') === 'paid') {
            $query->where('is_active', true)
                  ->where('token_balance', '>=', 500)
                  ->where('subscription_ends_at', '>', now());
        } elseif ($request->input('filter') === 'unpaid') {
            $query->where(function ($q) {
                $q->whereNull('subscription_ends_at')
                  ->orWhere('subscription_ends_at', '<=', now())
                  ->orWhere('token_balance', '<', 500);
            });
        }

        $users = $query->paginate(20)->withQueryString();
        $plans = BillingController::getPlans();

        return view('admin.users', compact('users', 'plans'));
    }

    /**
     * Ручная выдача тарифа пользователю (без оплаты через эквайринг)
     */
    public function grantPlan(Request $request, User $user)
    {
        $plans = BillingController::getPlans();

        $validated = $request->validate([
            'plan_code' => 'required|string|in:' . implode(',', array_keys($plans)),
            'months' => 'required|integer|min:1|max:24',
            'bonus_tokens' => 'nullable|integer|min:0',
        ]);

        $plan = $plans[$validated['plan_code']];
        $months = (int) $validated['months'];
        $tokensToAdd = ($plan['tokens'] * $months) + (int) ($validated['bonus_tokens'] ?? 0);

        $baseDate = ($user->subscription_ends_at && $user->subscription_ends_at->isFuture())
            ? $user->subscription_ends_at
            : now();

        $user->update([
            'plan_name' => $plan['name'],
            'token_balance' => $user->token_balance + $tokensToAdd,
            'subscription_ends_at' => $baseDate->addDays(30 * $months),
            'is_active' => true,
        ]);

        // Фиксируем в истории платежей с суммой 0 ₽ как ручную активацию
        Payment::create([
            'user_id' => $user->id,
            'plan_code' => $validated['plan_code'],
            'months' => $months,
            'amount' => 0,
            'tokens_amount' => $tokensToAdd,
            'status' => 'paid',
            'external_id' => 'manual_admin_' . auth()->id(),
        ]);

        return back()->with('success', "Пользователю {$user->name} выдан тариф «{$plan['name']}» на {$months} мес. (+ " . number_format($tokensToAdd, 0, '.', ' ') . " токенов).");
    }

    /**
     * Назначение персональной скидки (%) пользователю
     */
    public function updateDiscount(Request $request, User $user)
    {
        $validated = $request->validate([
            'personal_discount' => 'required|integer|min:0|max:90',
        ]);

        $user->update([
            'personal_discount' => $validated['personal_discount'],
        ]);

        return back()->with('success', "Персональная скидка для {$user->name} установлена: {$validated['personal_discount']}%.");
    }

    /**
     * Блокировка / разблокировка пользователя
     */
    public function toggleActive(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя заблокировать самого себя.');
        }

        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', $user->is_active ? "Пользователь {$user->name} разблокирован." : "Пользователь {$user->name} заблокирован.");
    }
}
