@extends('layouts.dashboard')

@section('title', 'Category Management')
@section('page_title', 'Category Management')
@section('page_subtitle', 'Create, update, and remove unused item categories')

@section('content')
<div class="row g-4">
    <!-- Add Category -->
    <div class="col-lg-4">
        <div class="saas-card p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--findit-navy);">Add New Category</h6>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label for="name" class="form-label small fw-semibold">Category Name <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="e.g., Musical Instruments" required>
                </div>
                <div>
                    <label for="icon" class="form-label small fw-semibold">Bootstrap Icon Class</label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', 'bi-tag') }}" class="form-control" placeholder="e.g., bi-laptop, bi-backpack">
                    <small class="text-muted">Use any <code>bi-*</code> icon name.</small>
                </div>
                <div>
                    <label for="description" class="form-label small fw-semibold">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control" placeholder="Brief summary of items in this category...">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-findit-primary">
                    <i class="bi bi-plus-circle me-1"></i> Create Category
                </button>
            </form>
        </div>
    </div>

    <!-- Category List -->
    <div class="col-lg-8">
        <div class="saas-card">
            <div class="p-3 p-md-4 border-bottom">
                <h6 class="fw-bold mb-0" style="color: var(--findit-navy);">All Item Categories ({{ $categories->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-saas mb-0">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Reports</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="stat-card-icon" style="width: 36px; height: 36px; font-size: 1rem; background-color: var(--findit-royal-soft); color: var(--findit-royal);">
                                            <i class="bi {{ $category->icon ?: 'bi-tag' }}"></i>
                                        </span>
                                        <span class="fw-semibold text-dark">{{ $category->name }}</span>
                                    </div>
                                </td>
                                <td class="small text-muted">{{ Str::limit($category->description, 60) ?: '—' }}</td>
                                <td><span class="badge bg-light text-dark border rounded-pill">{{ $category->reports_count }}</span></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        @if($category->reports_count === 0)
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this unused category?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light border text-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-light border text-muted" disabled title="In use by existing reports">
                                                <i class="bi bi-lock"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Category Modal -->
                            <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Edit Category</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body d-grid gap-3">
                                                <div>
                                                    <label class="form-label small fw-semibold">Name</label>
                                                    <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
                                                </div>
                                                <div>
                                                    <label class="form-label small fw-semibold">Icon Class</label>
                                                    <input type="text" name="icon" value="{{ $category->icon }}" class="form-control">
                                                </div>
                                                <div>
                                                    <label class="form-label small fw-semibold">Description</label>
                                                    <textarea name="description" rows="3" class="form-control">{{ $category->description }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-findit-outline btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-findit-primary btn-sm">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
