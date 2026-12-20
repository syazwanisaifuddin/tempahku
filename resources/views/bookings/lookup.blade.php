@extends('layouts.public', ['title' => 'Find my booking'])

@section('content')
    <div class="mx-auto max-w-md px-4 py-16 sm:px-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Find my booking</h1>
        <p class="mt-2 text-slate-600">Enter your booking reference and the phone number you booked with to view or cancel your appointment.</p>

        <form method="POST" action="{{ route('lookup.store') }}" class="card mt-8 space-y-5 p-6">
            @csrf
            <div>
                <label for="reference" class="label">Booking reference</label>
                <input id="reference" name="reference" value="{{ old('reference') }}" class="input font-mono uppercase tracking-wider" placeholder="TK-ABC123" required>
                @error('reference')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="label">Phone number</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="input" placeholder="012-345 6789" required>
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primary w-full py-3">Find booking</button>
        </form>
    </div>
@endsection
