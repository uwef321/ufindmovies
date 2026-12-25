@if (session('status'))
    <div role="status" class="toast fixed inset-x-4 bottom-6 z-50 mx-auto w-fit max-w-sm bg-ink px-5 py-3 text-sm font-medium text-ground">
        {{ session('status') }}
    </div>
@endif
