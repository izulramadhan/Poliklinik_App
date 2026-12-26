<div class="flex flex-wrap items-center gap-2" aria-label="Export data">
    <a href="{{ route('admin.exports.download', ['resource' => $resource, 'format' => 'excel']) }}" class="btn-secondary border-emerald-200 bg-emerald-50 text-emerald-700 hover:border-emerald-400 hover:text-emerald-800" title="Unduh seluruh data sebagai Excel">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14 3H5v18h14V8l-5-5Z"/><path d="M14 3v5h5M8 12l6 6m0-6-6 6"/></svg>
        Export Excel
    </a>
    <a href="{{ route('admin.exports.download', ['resource' => $resource, 'format' => 'pdf']) }}" class="btn-secondary border-rose-200 bg-rose-50 text-rose-700 hover:border-rose-400 hover:text-rose-800" title="Unduh seluruh data sebagai PDF">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14 3H5v18h14V8l-5-5Z"/><path d="M14 3v5h5M8 13h8m-8 4h6"/></svg>
        Export PDF
    </a>
</div>
