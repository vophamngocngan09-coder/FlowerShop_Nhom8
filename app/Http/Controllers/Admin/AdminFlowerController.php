<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFlowerRequest;
use App\Http\Requests\Admin\UpdateFlowerRequest;
use App\Http\Requests\Admin\UpdateFlowerStockRequest;
use App\Models\Category;
use App\Models\Flower;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminFlowerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Flower::query()
            ->with('category')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status') && in_array($request->input('status'), [Flower::STATUS_ACTIVE, Flower::STATUS_INACTIVE], true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('stock_status')) {
            match ($request->input('stock_status')) {
                'out_of_stock' => $query->where('stock', '<=', 0),
                'low_stock' => $query->where('stock', '>', 0)->where('stock', '<=', 5),
                'in_stock' => $query->where('stock', '>', 0),
                default => null,
            };
        }

        $flowers = $query->paginate(10)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();

        $flowerIdsWithOrders = OrderItem::query()
            ->whereIn('flower_id', $flowers->pluck('id'))
            ->distinct()
            ->pluck('flower_id')
            ->all();

        return view('admin.flowers.index', compact('flowers', 'categories', 'flowerIdsWithOrders'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.flowers.create', compact('categories'));
    }

    public function store(StoreFlowerRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $name = trim($validated['name']);
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('flowers', 'public');
        }

        Flower::query()->create([
            'category_id' => (int) $validated['category_id'],
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => isset($validated['description']) ? trim((string) $validated['description']) : null,
            'price' => $validated['price'],
            'stock' => (int) $validated['stock'],
            'image_path' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.flowers.index')
            ->with('success', 'Thêm sản phẩm hoa thành công.');
    }

    public function show(Flower $flower): View
    {
        $flower->load('category');
        $hasOrders = OrderItem::query()->where('flower_id', $flower->id)->exists();

        return view('admin.flowers.show', compact('flower', 'hasOrders'));
    }

    public function edit(Flower $flower): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.flowers.edit', compact('flower', 'categories'));
    }

    public function update(UpdateFlowerRequest $request, Flower $flower): RedirectResponse
    {
        $validated = $request->validated();
        $name = trim($validated['name']);
        $imagePath = $flower->image_path;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('flowers', 'public');
            $this->deleteImageIfUnused($flower->image_path, $flower->id);
            $imagePath = $newImagePath;
        }

        $flower->update([
            'category_id' => (int) $validated['category_id'],
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => isset($validated['description']) ? trim((string) $validated['description']) : null,
            'price' => $validated['price'],
            'stock' => (int) $validated['stock'],
            'image_path' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.flowers.index')
            ->with('success', 'Cập nhật sản phẩm thành công.');
    }

    public function toggleStatus(Flower $flower): RedirectResponse
    {
        $newStatus = $flower->status === Flower::STATUS_ACTIVE
            ? Flower::STATUS_INACTIVE
            : Flower::STATUS_ACTIVE;

        $flower->update(['status' => $newStatus]);

        $message = $newStatus === Flower::STATUS_ACTIVE
            ? 'Đã mở bán lại sản phẩm.'
            : 'Đã chuyển sản phẩm sang trạng thái ngừng kinh doanh.';

        return redirect()
            ->back()
            ->with('success', $message);
    }

    public function updateStock(UpdateFlowerStockRequest $request, Flower $flower): RedirectResponse
    {
        $validated = $request->validated();

        $flower->update([
            'stock' => (int) $validated['stock'],
        ]);

        return redirect()
            ->back()
            ->with('success', "Đã cập nhật tồn kho cho \"{$flower->name}\" thành {$flower->stock}.");
    }

    public function destroy(Flower $flower): RedirectResponse
    {
        if (OrderItem::query()->where('flower_id', $flower->id)->exists()) {
            return redirect()
                ->route('admin.flowers.index')
                ->with('error', 'Không thể xóa sản phẩm đã có lịch sử đơn hàng. Vui lòng ẩn/ngừng kinh doanh thay thế.');
        }

        $oldImage = $flower->image_path;
        $flowerId = $flower->id;
        $flower->delete();

        $this->deleteImageIfUnused($oldImage, $flowerId);

        return redirect()
            ->route('admin.flowers.index')
            ->with('success', 'Đã xóa sản phẩm.');
    }

    private function deleteImageIfUnused(?string $imagePath, int $excludeFlowerId): void
    {
        if (! $imagePath || Str::startsWith($imagePath, ['http://', 'https://'])) {
            return;
        }

        $isUsedElsewhere = Flower::query()
            ->where('id', '!=', $excludeFlowerId)
            ->where('image_path', $imagePath)
            ->exists();

        if (! $isUsedElsewhere && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
