<x-app-layout>

<x-slot name="header">
<h2 class="text-xl font-bold">Edit Employee</h2>
</x-slot>

<div class="py-6 max-w-xl mx-auto">

@if(session('success'))
<div class="text-green-600 mb-3">
{{ session('success') }}
</div>
@endif


<form method="POST"
      action="{{ route('admin.users.update',$user->id) }}"
      enctype="multipart/form-data">

@csrf


<label>Employee ID</label>
<input name="employee_id"
class="w-full border mb-2"
value="{{ $user->employee_id }}">


<label>Phone</label>
<input name="phone"
class="w-full border mb-2"
value="{{ $user->phone }}">


<label>Address</label>
<textarea name="address"
class="w-full border mb-2">
{{ $user->address }}
</textarea>


<label>Photo</label>
<input type="file" name="photo">

@if($user->photo)
<img src="{{ asset($user->photo) }}" width="80">
@endif


<button
class="bg-blue-500 text-white px-4 py-2 mt-3">
Save
</button>

</form>

</div>
</x-app-layout>
