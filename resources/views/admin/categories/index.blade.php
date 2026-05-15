@extends('layouts.admin')

@section('page-title', 'Kelola Kategori')
@section('breadcrumb', 'Kategori')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Daftar Kategori</h5>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Kategori
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th class="text-center">Jumlah Produk</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories->where('parent_id', null) as $category)
                    <tr class="table-active">
                        <td class="fw-bold"><i class="fas fa-folder-open me-2 text-primary"></i>{{ $category->name }}</td>
                        <td><code class="text-sm bg-light px-2 py-0.5 rounded">{{ $category->slug }}</code></td>
                        <td class="text-center"><span class="badge bg-info">{{ $category->products_count }}</span></td>
                        <td class="text-center">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @foreach($categories->where('parent_id', $category->id) as $child)
                        <tr>
                            <td class="fw-semibold ps-5"><i class="fas fa-subscript me-2 text-muted"></i>{{ $child->name }}</td>
                            <td><code class="text-sm bg-light px-2 py-0.5 rounded">{{ $child->slug }}</code></td>
                            <td class="text-center"><span class="badge bg-info">{{ $child->products_count }}</span></td>
                            <td class="text-center">
                                <a href="{{ route('admin.categories.edit', $child) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $child) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus sub-kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
