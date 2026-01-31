<x-app-layout>
    <div class="py-12">
        <div class="flex justify-center">
            <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-6 text-center">

                {{-- User --}}
                <h3 class="text-lg font-bold mb-2">
                    Welcome, {{ auth()->user()->name }} 👋
                </h3>

                {{-- Date --}}
                <p class="mb-3 text-gray-600">
                    📅 Today: {{ now()->format('d-m-Y') }}
                </p>

                {{-- Attendance Info --}}
                @php
                $attendance = \App\Models\Attendance::where('user_id', auth()->id())
                ->where('date', now()->toDateString())
                ->latest()
                ->first();
                @endphp

                @if($attendance)
                <p>🟢 Check In: {{ $attendance->check_in }}</p>
                <p>🔴 Check Out: {{ $attendance->check_out ?? 'Not yet' }}</p>
                @else
                <p>No attendance for today</p>
                @endif

                {{-- Buttons --}}
                <div class="mt-4 flex justify-center gap-4">
                    <button
                        id="checkInBtn"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                        Check In
                    </button>

                    <button
                        id="checkOutBtn"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                        Check Out
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Admin Uploaded Photo --}}
    @if(isset($notice) && $notice)
    <div class="mt-12 flex justify-center">
        <div class="max-w-md bg-white shadow-lg rounded-lg p-6 text-center">
            <h3 class="font-semibold mb-4 text-gray-700">
                📢 Notice from Admin
            </h3>
            <img
                src="{{ asset($notice->photo) }}"
                alt="Admin Notice"
                class="w-full rounded-lg shadow-md border">
        </div>
    </div>
    @endif

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- AJAX -->
    <script>
        const token = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content');

        function sendRequest(url) {
            fetch(url, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": token,
                    "Accept": "application/json"
                }
            })
            .then(res => res.json())
            .then(data => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: data.status,
                    title: data.message,
                    showConfirmButton: false,
                    timer: 2500
                });

                setTimeout(() => {
                    location.reload();
                }, 800);
            });
        }

        document.getElementById('checkInBtn')
            .addEventListener('click', () => {
                sendRequest("{{ route('checkin') }}");
            });

        document.getElementById('checkOutBtn')
            .addEventListener('click', () => {
                sendRequest("{{ route('checkout') }}");
            });
    </script>
</x-app-layout>