@extends('admin.layout')
@php($editing = $portfolio->exists)
@section('title', $editing ? 'Edit portofolio' : 'Tambah portofolio')
@section('styles')
  .grid{display:grid;grid-template-columns:1.2fr 1fr;gap:16px;align-items:start}
  .preview{aspect-ratio:16/9;border-radius:12px;background:var(--bg) center/cover no-repeat;display:grid;place-items:center;color:var(--gray);font-size:14px;border:1.5px dashed var(--line);overflow:hidden}
  .preview img{width:100%;height:100%;object-fit:cover}
  .drop{display:block;margin-top:10px}
  .row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  .foot{display:flex;gap:10px;justify-content:flex-end;margin-top:8px;flex-wrap:wrap}
  @media (max-width:820px){.grid{grid-template-columns:1fr}.row2{grid-template-columns:1fr}}
@endsection
@section('content')
  <div class="head">
    <div>
      <h1>{{ $editing ? 'Edit portofolio' : 'Tambah portofolio' }}</h1>
      <p>{{ $editing ? 'Perubahan langsung tampil di website setelah disimpan.' : 'Isi data proyek, unggah gambarnya, lalu simpan.' }}</p>
    </div>
    <a class="btn btn-light" href="{{ route('admin.portfolios.index') }}">← Kembali</a>
  </div>

  @if ($errors->any())<div class="alert err">Periksa kembali isian yang ditandai merah.</div>@endif

  <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store') }}">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="grid">
      <div class="card">
        <div class="field">
          <label for="title">Judul proyek*</label>
          <input id="title" type="text" name="title" value="{{ old('title', $portfolio->title) }}" placeholder="Contoh: Katering Masakan Rumahan" class="@error('title') is-invalid @enderror" required>
          @error('title')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="row2">
          <div class="field">
            <label for="category">Kategori*</label>
            <input id="category" type="text" name="category" list="cats" value="{{ old('category', $portfolio->category) }}" placeholder="Pilih atau ketik baru" class="@error('category') is-invalid @enderror" required>
            <datalist id="cats">@foreach ($categories as $c)<option value="{{ $c }}">@endforeach</datalist>
            <div class="hint">Dipakai untuk tombol filter di website.</div>
            @error('category')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="field">
            <label for="package">Paket</label>
            <select id="package" name="package">
              <option value="">— Tidak ditampilkan —</option>
              @foreach (\App\Models\Portfolio::PACKAGES as $pk)
                <option value="{{ $pk }}" @selected(old('package', $portfolio->package) === $pk)>Paket {{ $pk }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="field">
          <label for="description">Deskripsi singkat</label>
          <textarea id="description" name="description" maxlength="500" placeholder="Contoh: Website klinik dengan jadwal dokter, info antrian, dan tombol buat janji.">{{ old('description', $portfolio->description) }}</textarea>
          @error('description')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="row2">
          <div class="field">
            <label for="link_url">Link website (opsional)</label>
            <input id="link_url" type="url" name="link_url" value="{{ old('link_url', $portfolio->link_url) }}" placeholder="https://..." class="@error('link_url') is-invalid @enderror">
            <div class="hint">Jika diisi, tombol kartu jadi "Lihat website".</div>
            @error('link_url')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="field">
            <label for="sort_order">Urutan</label>
            <input id="sort_order" type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $portfolio->sort_order) }}">
            <div class="hint">Angka kecil tampil lebih dulu.</div>
          </div>
        </div>
        <label class="check"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $portfolio->is_published))> Tampilkan di website</label>
      </div>

      <div class="card">
        <div class="field" style="margin:0">
          <label for="image">Gambar{{ $editing ? '' : '*' }}</label>
          <div class="preview" id="preview">
            @if ($editing)<img src="{{ $portfolio->imageUrl() }}" alt="">@else<span>Belum ada gambar</span>@endif
          </div>
          <input class="drop @error('image') is-invalid @enderror" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" {{ $editing ? '' : 'required' }}>
          <div class="hint">JPG, PNG, atau WebP, maks. 8 MB. Ukuran ideal 16:9 (misal 1600×900). Gambar otomatis dioptimalkan.{{ $editing ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
          @error('image')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>
    <div class="foot">
      <a class="btn btn-light" href="{{ route('admin.portfolios.index') }}">Batal</a>
      <button class="btn btn-dark" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan & tampilkan' }}</button>
    </div>
  </form>

  <script>
    document.getElementById('image').addEventListener('change', e => {
      const f = e.target.files[0], box = document.getElementById('preview');
      if (!f) return;
      const img = document.createElement('img');
      img.src = URL.createObjectURL(f);
      box.replaceChildren(img);
    });
  </script>
@endsection
