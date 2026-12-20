@extends('layouts.admin', ['title' => 'Services'])

@section('subtitle', 'What customers can book online, with duration and price.')

@section('actions')
    <a href="{{ route('admin.services.create') }}" class="btn-primary">+ New service</a>
@endsection

@section('content')
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Service</th>
                        <th class="px-5 py-3">Duration</th>
                        <th class="px-5 py-3 text-right">Price</th>
                        <th class="px-5 py-3 text-right">Bookings</th>
                        <th class="px-5 py-3">Visibility</th>
                        <th class="px-5 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($services as $service)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-900">{{ $service->name }}</p>
                                <p class="max-w-md truncate text-xs text-slate-500">{{ $service->description }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">{{ $service->formattedDuration() }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-medium text-slate-900">{{ $service->formattedPrice() }}</td>
                            <td class="px-5 py-4 text-right">{{ $service->bookings_count }}</td>
                            <td class="px-5 py-4">
                                @if ($service->is_active)
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700"><span class="size-1.5 rounded-full bg-emerald-500"></span>Live</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500"><span class="size-1.5 rounded-full bg-slate-400"></span>Hidden</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('admin.services.edit', $service) }}" class="font-medium text-brand-700 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="ml-3 inline" onsubmit="return confirm('Delete this service?')">
                                    @csrf @method('DELETE')
                                    <button class="font-medium text-rose-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No services yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
