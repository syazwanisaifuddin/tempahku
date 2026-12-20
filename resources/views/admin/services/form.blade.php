@extends('layouts.admin', ['title' => $service->exists ? 'Edit service' : 'New service'])

@section('actions')
    <a href="{{ route('admin.services.index') }}" class="btn-secondary">← Back</a>
@endsection

@section('content')
    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="card max-w-2xl space-y-5 p-6 sm:p-8">
        @csrf
        @if ($service->exists) @method('PUT') @endif

        <div>
            <label for="name" class="label">Name</label>
            <input id="name" name="name" value="{{ old('name', $service->name) }}" class="input" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="label">Description</label>
            <textarea id="description" name="description" rows="3" class="input">{{ old('description', $service->description) }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="duration_minutes" class="label">Duration (minutes)</label>
                <input id="duration_minutes" name="duration_minutes" type="number" min="5" max="480" step="5" value="{{ old('duration_minutes', $service->duration_minutes) }}" class="input" required>
                @error('duration_minutes')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="price" class="label">Price (RM)</label>
                <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $service->exists ? number_format($service->price_cents / 100, 2, '.', '') : '') }}" class="input" required>
                @error('price')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="sort_order" class="label">Sort order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="input">
                @error('sort_order')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <label class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm ring-1 ring-slate-200">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="size-4 accent-brand-700" @checked(old('is_active', $service->is_active))>
            <span><span class="font-medium text-slate-900">Available for online booking</span><span class="block text-slate-500">Untick to hide it from customers without deleting it.</span></span>
        </label>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.services.index') }}" class="btn-secondary">Cancel</a>
            <button class="btn-primary">{{ $service->exists ? 'Save changes' : 'Create service' }}</button>
        </div>
    </form>
@endsection
