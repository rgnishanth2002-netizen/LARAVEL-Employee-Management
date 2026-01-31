<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Notice;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function index()
    {
        $announcements = Notice::latest()->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }
    
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|max:2048'
        ]);

        // Save to public/uploads folder
        $file = $request->file('photo');
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads'), $name);

        Notice::create([
            'photo' => 'uploads/'.$name
        ]);

        return back()->with('success', 'Photo Uploaded');
    }
}