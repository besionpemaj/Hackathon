<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountFormula;
use App\Models\UserSegment;
use Illuminate\Http\Request;

class SegmentController extends Controller
{
    /**
     * Slugs treated as "plan" segments (formula-driven).
     * Anything else is shown as an account-type segment with a single manual %.
     */
    private array $planSlugs = ['prepaid', 'postpaid'];

    public function index()
    {
        $segments = UserSegment::with('discountFormula')->get();
        $planSegments    = $segments->whereIn('slug', $this->planSlugs)->values();
        $accountSegments = $segments->whereNotIn('slug', $this->planSlugs)->values();

        return view('admin.segments.index', compact('planSegments', 'accountSegments'));
    }

    public function storeFormula(Request $request)
    {
        $validated = $request->validate([
            'segment_id'       => 'required|exists:user_segments,id',
            'base_percentage'  => 'required|numeric|min:0|max:50',
            'yearly_increment' => 'required|numeric|min:0|max:20',
            'max_years'        => 'required|integer|min:1|max:50',
            'max_discount'     => 'required|numeric|min:0|max:50',
        ]);

        $validated['is_active'] = true;

        DiscountFormula::updateOrCreate(
            ['segment_id' => $validated['segment_id']],
            $validated
        );

        return redirect()->route('admin.segments.index')->with('success', 'Formula e zbritjes u ruajt me sukses.');
    }

    public function destroyFormula(DiscountFormula $formula)
    {
        $formula->delete();
        return redirect()->route('admin.segments.index')->with('success', 'Formula u fshi me sukses.');
    }

    /**
     * Manual % applied to every product for users whose account_type matches
     * this segment slug (e.g. business). Stored on user_segments.account_discount_percent.
     */
    public function updateAccountDiscount(Request $request, UserSegment $segment)
    {
        $validated = $request->validate([
            'account_discount_percent' => 'required|numeric|min:0|max:50',
        ]);

        $segment->update([
            'account_discount_percent' => $validated['account_discount_percent'],
        ]);

        return redirect()->route('admin.segments.index')
            ->with('success', "Zbritja per grupin '{$segment->name}' u ruajt.");
    }
}
