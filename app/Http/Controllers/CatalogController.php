<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Flower;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class CatalogController extends Controller
{
    private const PER_PAGE = 12;

    public function home()
    {
        return view('catalog.home', [
            'categories' => Category::query()->available()->orderBy('name')->limit(6)->get(),
            'flowers' => Flower::query()
                ->available()
                ->with('category')
                ->latest('id')
                ->limit(8)
                ->get(),
        ]);
    }

    public function index(Request $request)
    {
        try {
            $filters = $this->validatedFilters($request);
        } catch (ValidationException $exception) {
            return redirect()->to($request->url())->withErrors($exception->errors());
        }
        $query = $this->flowersQuery();

        $this->applyFilters($query, $filters);

        return view('catalog.index', [
            'flowers' => $this->sort($query, $filters['sort'] ?? 'newest')
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'categories' => Category::query()->available()->orderBy('name')->get(),
            'filters' => $filters,
            'pageTitle' => 'Tất cả hoa',
            'activeCategory' => null,
        ]);
    }

    public function category(Request $request, Category $category)
    {
        abort_unless($category->status === Category::STATUS_ACTIVE, 404);
        try {
            $filters = $this->validatedFilters($request);
        } catch (ValidationException $exception) {
            return redirect()->to($request->url())->withErrors($exception->errors());
        }
        unset($filters['category_id']);
        $query = $this->flowersQuery()->where('category_id', $category->id);

        $this->applyFilters($query, $filters);

        return view('catalog.index', [
            'flowers' => $this->sort($query, $filters['sort'] ?? 'newest')
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'categories' => Category::query()->available()->orderBy('name')->get(),
            'filters' => $filters,
            'pageTitle' => $category->name,
            'activeCategory' => $category,
        ]);
    }

    public function show(int $flowerId)
    {
        $flower = Flower::query()
            ->available()
            ->with('category')
            ->findOrFail($flowerId);

        $relatedFlowers = Flower::query()
            ->available()
            ->with('category')
            ->where('category_id', $flower->category_id)
            ->where('id', '!=', $flower->getKey())
            ->latest('id')
            ->limit(4)
            ->get();

        return view('catalog.show', [
            'flower' => $flower,
            'relatedFlowers' => $relatedFlowers,
            'categories' => Category::query()->available()->orderBy('name')->get(),
        ]);
    }

    private function flowersQuery(): Builder
    {
        return Flower::query()->available()->with('category');
    }

    /** @return array{q:string|null,category_id:int|null,min_price:string|null,max_price:string|null,sort:string|null} */
    private function validatedFilters(Request $request): array
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,name_asc'],
        ], [], ['q'=>'từ khóa','category_id'=>'danh mục','min_price'=>'giá tối thiểu','max_price'=>'giá tối đa','sort'=>'sắp xếp']);
        $validator->validate();
        $filters = $validator->validated();

        if (isset($filters['min_price'], $filters['max_price'])
            && (float) $filters['min_price'] > (float) $filters['max_price']) {
            throw ValidationException::withMessages([
                'max_price' => 'Giá tối đa phải lớn hơn hoặc bằng giá tối thiểu.',
            ]);
        }

        if (!empty($filters['category_id'])) {
            $category = Category::query()->available()->find($filters['category_id']);
            if (!$category) {
                throw ValidationException::withMessages([
                    'category_id' => 'Danh mục đã chọn không tồn tại hoặc đang tạm ẩn.',
                ]);
            }
        }

        return $filters;
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (isset($filters['q']) && trim($filters['q']) !== '') {
            $keyword = trim($filters['q']);
            $query->where('name', 'like', '%'.$keyword.'%');
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $query->where('price', '<=', $filters['max_price']);
        }
    }

    private function sort(Builder $query, string $sort): Builder
    {
        return match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            'name_asc' => $query->orderBy('name')->orderBy('id'),
            default => $query->latest('id'),
        };
    }
}
