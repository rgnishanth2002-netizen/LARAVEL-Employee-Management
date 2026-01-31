<?php  // or your model name

namespace App\Http\Controllers;
use App\Models\Notice;   // or your model name

use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
   public function index()
{
   $date = now()->toDateString();

    $attendance = Attendance::where('user_id', Auth::id())->with('user')->get()
        ->where('date', $date)
        ->latest()
        ->first();
     $notice = Notice::latest()->first();

    return view('attendance.index', compact('attendance', 'notice'));
}

   public function checkin()
{
$date = now()->toDateString();
    $time = now()->format('H:i:s');

    $last = Attendance::where('user_id', Auth::id())
        ->where('date', $date)
        ->latest()
        ->first();

    if ($last && !$last->check_out) {
        return response()->json([
            'status' => 'error',
            'message' => 'Already checked in at ' . $last->check_in
        ]);
    }

    Attendance::create([
        'user_id' => Auth::id(),
        'date' => $date,
        'check_in' => $time,
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Checked in at ' . $time
    ]);
}

public function checkout()
{
 $date = now()->toDateString();
    $time = now()->format('H:i:s');

    $last = Attendance::where('user_id', Auth::id())
        ->where('date', $date)
        ->latest()
        ->first();

    if (!$last) {
        return response()->json([
            'status' => 'error',
            'message' => 'Please check in first'
        ]);
    }

    if ($last->check_out) {
        return response()->json([
            'status' => 'error',
            'message' => 'Already checked out at ' . $last->check_out
        ]);
    }

    $last->update([
        'check_out' => $time
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Checked out at ' . $time
      ]);
}

}