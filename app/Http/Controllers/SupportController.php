<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    public function getTickets(Request $request)
    {
        return response()->json(
            SupportTicket::where('vendor_id', Auth::id())->get()
        );
    }

    public function createTicket(Request $request)
    {
        $request->validate([
            'message' => 'required|min:3'
        ]);

        SupportTicket::create([
            'vendor_id' => Auth::id(),
            'message' => $request->message,
            'status' => 'open'
        ]);

        return response()->json(['success' => true]);
    }
}
