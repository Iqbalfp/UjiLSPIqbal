@php
    $isEdit = isset($item);
    $buttonLabel = $isEdit ? 'Simpan Perubahan' : 'Tambah Barang';
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label class="block text-sm font-medium text-slate-700">Nama Barang</label>
        <input
            name="name"
            value="{{ old('name', $item->name ?? '') }}"
            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none"
        />
        @error('name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Kode</label>
        <input
            name="code"
            value="{{ old('code', $item->code ?? '') }}"
            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none"
        />
        @error('code') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Kategori</label>
        <select name="category_id" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none">
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $item->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Jumlah Stok</label>
        <input
            type="number"
            name="quantity"
            min="0"
            value="{{ old('quantity', $item->quantity ?? 0) }}"
            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none"
        />
        @error('quantity') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Status</label>
        <select name="status" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none">
            @foreach(['tersedia' => 'Tersedia', 'dipinjam' => 'Dipinjam', 'rusak' => 'Rusak'] as $value => $label)
                <option value="{{ $value }}" {{ old('status', $item->status ?? 'tersedia') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6">
    <label class="block text-sm font-medium text-slate-700">Deskripsi</label>
    <textarea
        name="description"
        rows="4"
        class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none"
    >{{ old('description', $item->description ?? '') }}</textarea>
    @error('description') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
</div>

<button type="submit" class="mt-6 inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">{{ $buttonLabel }}</button>
