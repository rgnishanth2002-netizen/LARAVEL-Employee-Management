<x-app-layout>

<x-slot name="header">
    <center><h2 class="text-xl font-bold">Admin - Employees</h2></center>
</x-slot>

<div class="py-6 max-w-6xl mx-auto">

<table class="w-full border">

<tr class="bg-gray-200 text-center">
<th>Name</th>
<th>Email</th>
<th>Employee ID</th>
<th>Action</th>
</tr>

@foreach($users as $user)
<tr class="border text-center">

<td>{{ $user->name }}</td>
<td>{{ $user->email }}</td>
<td>{{ $user->employee_id }}</td>

<td>
<a href="{{ route('admin.users.edit',$user->id) }}"
class="text-blue-600">
Edit
</a>
</td>

</tr>
@endforeach

</table>

</div>
</x-app-layout>
