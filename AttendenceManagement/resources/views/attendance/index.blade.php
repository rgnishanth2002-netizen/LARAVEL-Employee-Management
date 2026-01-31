@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h3 class="text-lg font-bold mb-4">

        @if(session('success'))
            <span class="text-green-600">
                ✅ {{ session('success') }}
            </span>
        @endif

        @if(session('error'))
            <span class="text-red-600">
                ❌ {{ session('error') }}
            </span>
        @endif

    </h3>

    <p class="mb-2">
        📅 Today: {{ now()->format('d-m-Y') }}
    </p>

    @if($attendance)
        <p>🟢 Check In: {{ $attendance->check_in }}</p>
        <p>🔴 Check Out: {{ $attendance->check_out ?? 'Not yet' }}</p>
    @else
        <p>No attendance for today</p>
    @endif


    <div class="mt-4 flex gap-4">

        <!-- Check In -->
        <form method="POST" action="{{ route('checkin') }}">
            @csrf
            <button
                class="bg-green-500 text-white px-4 py-2 rounded">
                Check In
            </button>
        </form>

        <!-- Check Out -->
        <form method="POST" action="{{ route('checkout') }}">
            @csrf
            <button
                class="bg-red-500 text-white px-4 py-2 rounded">
                Check Out
            </button>
        </form>

    </div>

    {{-- Admin Uploaded Photo --}}
    @if(isset($notice) && $notice)
        <div class="mt-6 text-center">

            <h3 class="font-semibold mb-2 text-gray-700">
                📢 Notice from Admin
            </h3>

            <img
                src="{{ asset('storage/' . $notice->photo) }}"
                alt="Admin Notice"
                class="mx-auto w-64 rounded-lg shadow-md border"
            >

        </div>
    @endif
</div>
@endsection