<?php
namespace App\Http\Controllers\Admin;
use App\Models\Notice;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // All Employees
    public function index()
    {
        $users = User::where('role','user')->get();

        return view('admin.users.index', compact('users'));
    }


    // Edit Page
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }


    // Update Employee
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'employee_id' => 'nullable',
            'phone' => 'nullable',
            'address' => 'nullable',
            'photo' => 'nullable|image|max:2048',
        ]);


        // Upload photo
        if ($request->hasFile('photo')) {

            $file = $request->file('photo');
            $name = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/profile'), $name);

            $user->photo = 'uploads/profile/'.$name;
        }


        $user->update([
            'employee_id' => $request->employee_id,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);


        return back()->with('success','Updated Successfully');
    }

    public function uploadNotice(Request $request)
{
    // Only admin allowed
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    $request->validate([
        'image' => 'required|image|max:2048'
    ]);

    $path = $request->file('image')->store('notices', 'public');

    Notice::create([
        'image' => $path
    ]);

    return back()->with('success', 'Notice Uploaded');
}

}
