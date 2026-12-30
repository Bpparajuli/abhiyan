<div class="ab-card p-6">
    <form method="GET" action="{{ route('packages.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-brand-muted mb-1.5">Destination</label>
            <input type="text" name="destination" placeholder="Where to?" value="{{ request('destination') }}"
                class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-dark text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-brand-muted mb-1.5">Check In</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-dark text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-brand-muted mb-1.5">Check Out</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-dark text-sm">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full ab-btn-secondary !rounded-xl !py-2.5">Search</button>
        </div>
    </form>
</div>
