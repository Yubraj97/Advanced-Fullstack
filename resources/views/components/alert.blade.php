@if (session('success'))
    <div role="alert"
         class="mb-6 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
        <span aria-hidden="true">✅</span>
        <span>{{ session('success') }}</span>
    </div>
@endif
