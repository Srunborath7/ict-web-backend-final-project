@extends('layout.master')

@section('title', 'Category | ICT Center')
@section('search_placeholder', 'Search categories...')

@section('content')
  <!-- Page Header -->
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Course Categories</h4>
      <p class="text-muted mb-0 small">Organize and manage ICT Center course categories.</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('dashboard') }}" class="btn btn-outline-brand btn-sm d-flex align-items-center gap-1 px-3">
        <i class="bi bi-arrow-left"></i>
        <span>Dashboard</span>
      </a>
      <button
        type="button"
        class="btn btn-brand btn-sm d-flex align-items-center gap-1 px-3"
        data-bs-toggle="modal"
        data-bs-target="#addCategoryModal"
      >
        <i class="bi bi-plus-lg"></i>
        <span>Add Category</span>
      </button>
    </div>
  </div>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
      <ul class="mb-0 ps-3 small">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Summary Cards -->
  <div class="row g-3 g-lg-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-4">
      <div class="dash-card stat-card p-3 p-lg-4 h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small fw-semibold">Total Categories</span>
            <h3 class="fw-bold mt-2 mb-1">{{ $categories->count() }}</h3>
            <span class="badge badge-soft-brand rounded-pill px-2 py-1 small">All tracks</span>
          </div>
          <div class="stat-icon stat-icon-brand">
            <i class="bi bi-tags-fill"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-4">
      <div class="dash-card stat-card p-3 p-lg-4 h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small fw-semibold">Active Categories</span>
            <h3 class="fw-bold mt-2 mb-1">{{ $categories->where('status', 'Active')->count() }}</h3>
            <span class="badge badge-soft-success rounded-pill px-2 py-1 small">Published</span>
          </div>
          <div class="stat-icon stat-icon-emerald">
            <i class="bi bi-check2-circle"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-4">
      <div class="dash-card stat-card p-3 p-lg-4 h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small fw-semibold">Draft Categories</span>
            <h3 class="fw-bold mt-2 mb-1">{{ $categories->where('status', 'Draft')->count() }}</h3>
            <span class="badge badge-soft-warning rounded-pill px-2 py-1 small">Unpublished</span>
          </div>
          <div class="stat-icon stat-icon-amber">
            <i class="bi bi-file-earmark-text"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Category Table -->
  <div class="dash-card overflow-hidden">
    <div class="p-3 p-lg-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 border-bottom">
      <div>
        <h6 class="fw-bold mb-0">Category List</h6>
        <small class="text-muted">Filter or manage available course categories</small>
      </div>
      <div class="d-flex gap-2">
        <select id="statusFilter" class="form-select form-select-sm" style="width: auto;">
          <option value="all" selected>All Status</option>
          <option value="Active">Active</option>
          <option value="Draft">Draft</option>
        </select>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-modern mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Category Name</th>
            <th>Slug</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody id="studentTableBody">
          @forelse ($categories as $index => $category)
            <tr data-status="{{ $category->status }}">
              <td class="text-muted fw-semibold">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
              <td>
                <div class="fw-semibold">{{ $category->name }}</div>
                @if ($category->description)
                  <div class="text-muted small">{{ $category->description }}</div>
                @endif
              </td>
              <td><code>{{ $category->slug }}</code></td>
              <td>
                @if ($category->status === 'Active')
                  <span class="badge badge-soft-success rounded-pill px-3 py-1">Active</span>
                @else
                  <span class="badge badge-soft-warning rounded-pill px-3 py-1">Draft</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <button
                    type="button"
                    class="btn btn-sm btn-light border"
                    data-bs-toggle="modal"
                    data-bs-target="#editCategoryModal-{{ $category->id }}"
                    aria-label="Edit {{ $category->name }}"
                  >
                    <i class="bi bi-pencil"></i>
                  </button>
                  <form
                    action="{{ route('category.destroy', $category->id) }}"
                    method="POST"
                    class="d-inline"
                    onsubmit="return confirm('Delete this category?');"
                  >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-light border text-danger" aria-label="Delete {{ $category->name }}">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                No categories found. Click <strong>Add Category</strong> to create one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection

@section('modals')
  <!-- Add Category Modal -->
  <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow rounded-4">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fw-bold" id="addCategoryModalLabel">Add New Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('category.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label for="categoryName" class="form-label small fw-semibold">Category Name</label>
              <input type="text" class="form-control" id="categoryName" name="name" placeholder="e.g. Data Science" required />
            </div>
            <div class="mb-3">
              <label for="categoryDescription" class="form-label small fw-semibold">Description</label>
              <textarea class="form-control" id="categoryDescription" name="description" rows="2" placeholder="Short description..."></textarea>
            </div>
            <div>
              <label for="categoryStatus" class="form-label small fw-semibold">Status</label>
              <select class="form-select" id="categoryStatus" name="status" required>
                <option value="Active">Active</option>
                <option value="Draft">Draft</option>
              </select>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-brand">Save Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Category Modals -->
  @foreach ($categories as $category)
    <div class="modal fade" id="editCategoryModal-{{ $category->id }}" tabindex="-1" aria-labelledby="editCategoryModalLabel-{{ $category->id }}" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
          <div class="modal-header border-bottom">
            <h5 class="modal-title fw-bold" id="editCategoryModalLabel-{{ $category->id }}">Edit Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ route('category.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
              <div class="mb-3">
                <label for="editCategoryName-{{ $category->id }}" class="form-label small fw-semibold">Category Name</label>
                <input type="text" class="form-control" id="editCategoryName-{{ $category->id }}" name="name" value="{{ $category->name }}" required />
              </div>
              <div class="mb-3">
                <label for="editCategoryDescription-{{ $category->id }}" class="form-label small fw-semibold">Description</label>
                <textarea class="form-control" id="editCategoryDescription-{{ $category->id }}" name="description" rows="2">{{ $category->description }}</textarea>
              </div>
              <div>
                <label for="editCategoryStatus-{{ $category->id }}" class="form-label small fw-semibold">Status</label>
                <select class="form-select" id="editCategoryStatus-{{ $category->id }}" name="status" required>
                  <option value="Active" {{ $category->status === 'Active' ? 'selected' : '' }}>Active</option>
                  <option value="Draft" {{ $category->status === 'Draft' ? 'selected' : '' }}>Draft</option>
                </select>
              </div>
            </div>
            <div class="modal-footer border-top">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-brand">Update Category</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach
@endsection
