  <footer class="px-4 py-3 border-top bg-white text-muted small d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-auto">
    <div>&copy; {{ date('Y') }} <strong>ICT Center</strong>. All rights reserved.</div>
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('dashboard') }}" class="text-muted">Dashboard</a>
      <a href="{{ route('category') }}" class="text-muted">Categories</a>
    </div>
  </footer>
</div>
