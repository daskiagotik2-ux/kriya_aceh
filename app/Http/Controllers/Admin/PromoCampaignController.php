<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePromoCampaignRequest;
use App\Models\Category;
use App\Models\PromoCampaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PromoCampaignController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', PromoCampaign::class);
        $promotions = PromoCampaign::query()->orderByDesc('is_active')->orderBy('name')->paginate(20);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create(): View
    {
        Gate::authorize('create', PromoCampaign::class);

        return view('admin.promotions.create', ['categories' => Category::query()->orderBy('name')->get()]);
    }

    public function store(StorePromoCampaignRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $quota = $data['quota_total'] ?? null;
        PromoCampaign::create([
            ...$data,
            'category_slugs' => array_values($data['category_slugs']),
            'quota_total' => $quota,
            'quota_remaining' => $quota,
        ]);

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil dibuat.');
    }

    public function edit(PromoCampaign $promotion): View
    {
        Gate::authorize('update', $promotion);

        return view('admin.promotions.edit', [
            'promotion' => $promotion,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(StorePromoCampaignRequest $request, PromoCampaign $promotion): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($data, $promotion): void {
            $locked = PromoCampaign::query()->lockForUpdate()->findOrFail($promotion->id);
            $usedQuota = $locked->quota_total === null || $locked->quota_remaining === null
                ? 0
                : max(0, $locked->quota_total - $locked->quota_remaining);
            $quota = $data['quota_total'] ?? null;

            abort_if(
                $usedQuota > 0 && ($quota === null || $quota < $usedQuota || $data['quota_mode'] === 'none'),
                422,
                'Kuota tidak dapat dihapus atau dikurangi di bawah jumlah yang sudah digunakan.',
            );

            $locked->update([
                ...Arr::except($data, ['key', 'quota_total']),
                'category_slugs' => array_values($data['category_slugs']),
                'quota_total' => $quota,
                'quota_remaining' => $quota === null ? null : $quota - $usedQuota,
            ]);
        });

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil diperbarui.');
    }
}
