<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(): View
    {
        return view('admin.stocks', [
            'stockItems' => StockItem::query()
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
            'allStockItems' => StockItem::query()
                ->orderBy('name')
                ->get(['id', 'name', 'category', 'quantity', 'unit']),
            'stockItemCount' => StockItem::query()->count(),
            'reorderCount' => StockItem::query()
                ->whereColumn('quantity', '<=', 'reorder_level')
                ->count(),
            'unitCount' => StockItem::query()->distinct()->count('unit'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules());

        if ($validator->fails()) {
            return redirect()
                ->route('admin.stocks')
                ->withErrors($validator, 'createStockItem')
                ->withInput($request->only($this->inputFields()));
        }

        StockItem::query()->create($validator->validated());

        return redirect()->route('admin.stocks')->with('status', 'Stock material added.');
    }

    public function update(Request $request, StockItem $stockItem): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules());
        $errorBag = 'stock-item-'.$stockItem->id;

        if ($validator->fails()) {
            return redirect()
                ->route('admin.stocks')
                ->withErrors($validator, $errorBag)
                ->withInput([
                    'stockItems' => [
                        $stockItem->id => $request->only($this->inputFields()),
                    ],
                ]);
        }

        $stockItem->fill($validator->validated())->saveOrFail();

        return redirect()->route('admin.stocks')->with('status', 'Stock material updated.');
    }

    public function updateQuantity(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'stock_item_id' => ['required', 'integer', 'exists:stock_items,id'],
            'quantity' => ['required', 'numeric', 'decimal:0,3', 'min:0', 'max:999999999.999'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.stocks')
                ->withErrors($validator, 'stockQuantity')
                ->withInput($request->only(['stock_item_id', 'stock_item_label', 'quantity']));
        }

        $data = $validator->validated();
        $stockItem = StockItem::query()->findOrFail($data['stock_item_id']);
        $stockItem->update(['quantity' => $data['quantity']]);

        return redirect()->route('admin.stocks')->with('status', 'Stock quantity updated.');
    }

    public function destroy(StockItem $stockItem): RedirectResponse
    {
        $stockItem->delete();

        return redirect()->route('admin.stocks')->with('status', 'Stock material removed.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'quantity' => ['required', 'numeric', 'decimal:0,3', 'min:0', 'max:999999999.999'],
            'unit' => ['required', 'string', 'max:20'],
            'reorder_level' => ['required', 'numeric', 'decimal:0,3', 'min:0', 'max:999999999.999'],
        ];
    }

    /**
     * @return list<string>
     */
    private function inputFields(): array
    {
        return ['name', 'category', 'quantity', 'unit', 'reorder_level'];
    }
}
