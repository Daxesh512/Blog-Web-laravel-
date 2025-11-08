<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminMessage;
use Illuminate\Http\Request;

class AdminMessageController extends Controller
{
    public function admin_send()
    {
        return view('admin.message-user');
    }
    public function admin_send_post(Request $request)
    {
        AdminMessage::create([
            'message_id' => $request->message_id,
            'message' => $request->message
        ]);
        return redirect()->route('admin.messages');
    }
}
