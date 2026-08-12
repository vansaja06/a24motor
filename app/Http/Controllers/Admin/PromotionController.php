<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::latest()->paginate(10);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatePromotion($request);
        Promotion::create($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Promosi berhasil ditambahkan.');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $data = $this->validatePromotion($request, $promotion->id);
        $promotion->update($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Promosi berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();

        return redirect()->route('admin.promotions.index')->with('success', 'Promosi berhasil dihapus.');
    }

    public function toggle(Promotion $promotion)
    {
        $promotion->update(['is_active' => ! $promotion->is_active]);

        return redirect()->route('admin.promotions.index')->with('success', 'Status promosi diperbarui.');
    }

    private function validatePromotion(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = $ignoreId ? "unique:promotions,promo_code,$ignoreId" : 'unique:promotions,promo_code';

        $data = $request->validate([
            'promo_code' => ['required', 'string', 'max:255', $uniqueRule],
            'description' => 'nullable|string',
            'discount' => ['required', 'numeric', 'min:0', function ($attribute, $value, $fail) use ($request) {
                if ($request->discount_type === 'percentage' && $value > 100) {
                    $fail('Diskon persentase tidak boleh lebih dari 100%.');
                }
            }],
            'discount_type' => 'required|in:percentage,fixed',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        return [
            ...$data,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
