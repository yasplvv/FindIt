@extends(auth()->check() ? 'layouts.dashboard' : 'layouts.app')

@section('title', 'Browse Lost & Found Items — FindIt')
@section('page_title', 'Browse Items')
@section('page_subtitle', 'Search approved lost and found items reported across campus')

@section('content')
<div class="{{ auth()->check() ? '' : 'container py-4 py-md-5' }}">
    @guest
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color: var(--findit-navy);">Item Discovery Catalog</h2>
                <p class="text-muted mb-0">Browse approved lost and found belongings reported at school.</p>
            </div>
            <a href="{{ route('login') }}" class="btn btn-findit-primary">
                <i class="bi bi-plus-circle me-1"></i> Sign In to Report or Claim
            </a>
        </div>
    @endguest

    <!-- Search & Filter Bar -->
    <div class="saas-card p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('items.browse') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label small fw-semibold text-muted">Search Item or Keyword</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Name, brand, color, keyword...">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <label for="type" class="form-label small fw-semibold text-muted">Report Type</label>
                <select id="type" name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="FOUND" @selected(request('type') === 'FOUND')>Found Items</option>
                    <option value="LOST" @selected(request('type') === 'LOST')>Lost Items</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="category" class="form-label small fw-semibold text-muted">Category</label>
                <select id="category" name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="location" class="form-label small fw-semibold text-muted">Location</label>
                <input type="text" id="location" name="location" list="locationSuggestions" value="{{ request('location') }}" class="form-control" placeholder="e.g., Library">
                <datalist id="locationSuggestions">
                    @foreach($locations as $loc)
                        <option value="{{ $loc }}">
                    @endforeach
                </datalist>
            </div>

            <div class="col-6 col-md-2">
                <label for="date" class="form-label small fw-semibold text-muted">Date Reported</label>
                <input type="date" id="date" name="date" value="{{ request('date') }}" class="form-control">
            </div>

            <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                <div class="d-flex align-items-center gap-2">
                    <label for="sort" class="small fw-semibold text-muted mb-0">Sort by:</label>
                    <select id="sort" name="sort" class="form-select form-select-sm w-auto">
                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest First</option>
                        <option value="oldest" @selected(request('sort') === 'oldest')>Oldest First</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('items.browse') }}" class="btn btn-findit-outline btn-sm">Reset Filters</a>
                    <button type="submit" class="btn btn-findit-primary btn-sm px-4">
                        <i class="bi bi-funnel me-1"></i> Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Grid -->
    <div class="row g-4">
        @forelse($reports as $report)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <x-item-card :report="$report" />
            </div>
        @empty
            <div class="col-12">
                <div class="saas-card p-5 text-center">
                    <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
                    <h5 class="fw-bold" style="color: var(--findit-navy);">No matching items found</h5>
                    <p class="text-muted small mb-3">Try broadening your search keywords or resetting the active filters.</p>
                    <a href="{{ route('items.browse') }}" class="btn btn-findit-outline btn-sm">Show All Active Items</a>
                </div>
            </div>
        @endforelse
    </div>

    <x-pagination :paginator="$reports" />
</div>
@endsection
