<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogController extends Controller
{
    /** Katalog semua produk (/katalog) atau satu kategori (/katalog/{category}). */
    public function index(Request $request, ?Category $category = null)
    {
        // Parameter URL bisa berupa array (?q[]=x), dan (string) pada array menyebabkan error 500.
        $term = $this->textQuery($request, 'q');
        $sort = in_array($request->query('urut'), ['nama', 'kode'], true) ? $request->query('urut') : '';
        $materials = array_values(array_intersect($this->listQuery($request->query('bahan')), array_keys(Product::MATERIALS)));

        // Pilihan bahan yang benar-benar dipakai produk di halaman ini.
        $used = Product::active()
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->whereNotNull('material')->distinct()->pluck('material');
        $materialOptions = collect(array_keys(Product::MATERIALS))->filter(fn ($key) => $used->contains($key))->values();

        $products = Product::active()
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($materials, fn ($q) => $q->whereIn('material', $materials))
            ->when($term !== '', function ($q) use ($term) {
                $like = '%'.addcslashes($term, '%_\\').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('code', 'like', $like));
            })
            ->when($sort === 'nama', fn ($q) => $q->orderBy('name'))
            ->when($sort === 'kode', fn ($q) => $q->orderByRaw($this->numericCode()))
            ->when($sort === '', fn ($q) => $q->orderBy('sort_order')->orderByDesc('id'))
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withCount(['products as products_count' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')->orderBy('name_id')->get();

        return view('catalog', compact('category', 'categories', 'products', 'term', 'sort', 'materials', 'materialOptions'));
    }

    /** Parameter query berupa teks; bila bukan teks (mis. array), dianggap kosong. */
    private function textQuery(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }

    /** Parameter query berupa daftar teks; elemen yang bukan teks dibuang. */
    private function listQuery(mixed $value): array
    {
        return array_values(array_filter((array) $value, 'is_string'));
    }

    /** Kode produk berupa angka disimpan sebagai teks; urutkan sebagai angka. */
    private function numericCode(): string
    {
        return DB::connection()->getDriverName() === 'sqlite'
            ? 'CAST(code AS INTEGER)'
            : 'CAST(code AS UNSIGNED)';
    }
}
