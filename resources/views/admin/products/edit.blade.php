@extends('layouts.admin')

@section('page-title', 'Edit Produk')
@section('breadcrumb', 'Produk')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="card-title mb-0">Edit Produk</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories->where('parent_id', null) as $cat)
                        <optgroup label="{{ $cat->name }}">
                            @foreach($categories->where('parent_id', $cat->id) as $child)
                                <option value="{{ $child->id }}" {{ old('category_id', $product->category_id) == $child->id ? 'selected' : '' }}>{{ $child->name }}</option>
                            @endforeach
                            @if($categories->where('parent_id', $cat->id)->isEmpty())
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endif
                        </optgroup>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Merek / Brand</label>
                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror" value="{{ old('brand', $product->brand) }}" placeholder="Contoh: Lautan Steel, Perwira">
                @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $product->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Diskon (opsional)</label>
                    <input type="number" name="discount_price" class="form-control @error('discount_price') is-invalid @enderror" value="{{ old('discount_price', $product->discount_price) }}">
                    @error('discount_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" required>
                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-check">
                        <input type="checkbox" name="include_ppn" value="1" class="form-check-input" id="includePpn" {{ old('include_ppn', $product->include_ppn) ? 'checked' : '' }}>
                        <label class="form-check-label" for="includePpn">Sudah Termasuk PPN</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check">
                        <input type="checkbox" name="free_shipping" value="1" class="form-check-input" id="freeShipping" {{ old('free_shipping', $product->free_shipping) ? 'checked' : '' }}>
                        <label class="form-check-label" for="freeShipping">Gratis Ongkir</label>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar Produk</label>
                @if($product->image)
                    <div class="mb-2">
                        <img src="{{ asset($product->image) }}" class="rounded" style="width:96px;height:96px;object-fit:cover;">
                    </div>
                @endif
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Kosongkan jika tidak ingin mengubah gambar</div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Update</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
