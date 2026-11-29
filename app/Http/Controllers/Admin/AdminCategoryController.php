<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Category::query()
            ->withCount('flowers')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('status') && in_array($request->input('status'), [Category::STATUS_ACTIVE, Category::STATUS_INACTIVE], true)) {
            $query->where('status', $request->input('status'));
        }

        $categories = $query->paginate(10)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $name = trim($validated['name']);

        Category::query()->create([
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => isset($validated['description']) ? trim((string) $validated['description']) : null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Thêm danh mục thành công.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();
        $name = trim($validated['name']);

        $category->update([
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => isset($validated['description']) ? trim((string) $validated['description']) : null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Cập nhật danh mục thành công.');
    }

    public function toggleStatus(Category $category): RedirectResponse
    {
        $newStatus = $category->status === Category::STATUS_ACTIVE
            ? Category::STATUS_INACTIVE
            : Category::STATUS_ACTIVE;

        $category->update(['status' => $newStatus]);

        $message = $newStatus === Category::STATUS_ACTIVE
            ? 'Đã hiển thị lại danh mục.'
            : 'Đã ẩn danh mục khỏi cửa hàng.';

        return redirect()
            ->route('admin.categories.index')
            ->with('success', $message);
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->flowers()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Không thể xóa cứng danh mục đang có sản phẩm tham chiếu. Vui lòng ẩn danh mục thay thế.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Đã xóa danh mục.');
    }
}
