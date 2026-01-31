@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold mb-6">Upload Announcement</h2>

        @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('admin.upload-photo') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow">
            @csrf
            <div class="mb-4">
                <label for="photo" class="block text-gray-700 font-semibold mb-2">Select Photo</label>
                <input type="file" class="w-full border rounded px-3 py-2 @error('photo') border-red-500 @enderror"
                    id="photo" name="photo" accept="image/*" required>
                @error('photo')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Upload</button>
        </form>

        <hr class="my-8">

        <h3 class="text-xl font-bold mb-4">Recent Announcements</h3>
        @forelse($announcements as $announcement)
        <div class="mb-4">
            <img src="{{ asset($announcement->photo) }}" alt="Announcement" class="w-full rounded shadow">
            <small class="text-gray-500">{{ $announcement->created_at->format('Y-m-d H:i') }}</small>
        </div>
        @empty
        <p class="text-gray-500">No announcements yet</p>
        @endforelse

        {{ $announcements->links() }}
    </div>
</div>
@endsection