<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('admin.portfolios.index', [
            'portfolios' => Portfolio::ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.portfolios.form', [
            'portfolio' => new Portfolio(['is_published' => true, 'sort_order' => (Portfolio::max('sort_order') ?? 0) + 1]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);
        $data['image_path'] = ImageUploader::store($request->file('image'));

        Portfolio::create($data);

        return redirect()->route('admin.portfolios.index')->with('status', 'Portofolio berhasil ditambahkan dan sudah tampil di website.');
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.form', [
            'portfolio' => $portfolio,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $this->validated($request, false);

        if ($request->hasFile('image')) {
            $old = $portfolio->image_path;
            $data['image_path'] = ImageUploader::store($request->file('image'));
            ImageUploader::delete($old);
        }

        $portfolio->update($data);

        return redirect()->route('admin.portfolios.index')->with('status', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        ImageUploader::delete($portfolio->image_path);
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')->with('status', 'Portofolio dihapus.');
    }

    public function toggle(Portfolio $portfolio): RedirectResponse
    {
        $portfolio->update(['is_published' => ! $portfolio->is_published]);

        return back()->with('status', $portfolio->is_published ? 'Portofolio ditampilkan di website.' : 'Portofolio disembunyikan dari website.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'package' => ['nullable', Rule::in(Portfolio::PACKAGES)],
            'description' => ['nullable', 'string', 'max:500'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], [
            'image.required' => 'Gambar portofolio wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 8 MB.',
            'title.required' => 'Judul wajib diisi.',
            'category.required' => 'Kategori wajib diisi.',
            'link_url.url' => 'Link harus diawali http:// atau https://',
        ]);

        unset($data['image']);
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    private function categories(): array
    {
        return Portfolio::query()->distinct()->orderBy('category')->pluck('category')
            ->merge(['Kuliner', 'Kesehatan', 'Properti', 'Jasa', 'Personal Brand', 'Pendidikan', 'Otomotif', 'Toko Online'])
            ->unique()->values()->all();
    }
}
