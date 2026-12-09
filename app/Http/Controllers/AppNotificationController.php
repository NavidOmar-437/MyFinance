<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\Request;

class AppNotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications=AppNotification::where('user_id',$request->user()->id)->latest()->paginate(20);
        return view('notifications.index',compact('notifications'));
    }

    public function read(Request $request,AppNotification $notification)
    {
        abort_unless($notification->user_id===$request->user()->id,403);
        $notification->update(['read_at'=>now()]);
        return back()->with('success','Notifikasi ditandai sudah dibaca.');
    }

    public function readAll(Request $request)
    {
        AppNotification::where('user_id',$request->user()->id)->whereNull('read_at')->update(['read_at'=>now()]);
        return back()->with('success','Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(Request $request,AppNotification $notification)
    {
        abort_unless($notification->user_id===$request->user()->id,403);
        $notification->delete();
        return back()->with('success','Notifikasi dihapus.');
    }
}
