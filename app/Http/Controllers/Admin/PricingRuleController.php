<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePricingRuleRequest;
use App\Http\Requests\Admin\UpdatePricingRuleRequest;
use App\Models\PricingRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PricingRuleController extends Controller
{
    public function index(Request $request): View
    {
        $rules = PricingRule::query()
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status') === 'active'))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pricing-rules.index', [
            'rules' => $rules,
            'filters' => $request->only('status'),
        ]);
    }

    public function create(): View
    {
        return view('admin.pricing-rules.create', [
            'rule' => new PricingRule([
                'profit_type' => PricingRule::TYPE_PERCENT,
                'round_to' => PricingRule::ROUND_NONE,
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(StorePricingRuleRequest $request): RedirectResponse
    {
        PricingRule::query()->create($request->validated());

        return redirect()->route('admin.pricing-rules.index')->with('success', 'Regla de precio creada correctamente.');
    }

    public function edit(PricingRule $pricingRule): View
    {
        return view('admin.pricing-rules.edit', [
            'rule' => $pricingRule,
        ]);
    }

    public function update(UpdatePricingRuleRequest $request, PricingRule $pricingRule): RedirectResponse
    {
        $pricingRule->update($request->validated());

        return redirect()->route('admin.pricing-rules.index')->with('success', 'Regla de precio actualizada correctamente.');
    }

    public function destroy(PricingRule $pricingRule): RedirectResponse
    {
        $pricingRule->delete();

        return redirect()->route('admin.pricing-rules.index')->with('success', 'Regla de precio eliminada correctamente.');
    }

    public function toggle(PricingRule $pricingRule): RedirectResponse
    {
        $pricingRule->update(['is_active' => ! $pricingRule->is_active]);

        return back()->with('success', 'Estado de la regla actualizado.');
    }
}
