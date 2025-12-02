<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;

class VendorSupportController extends Controller
{
    public function getTickets(Request $request)
    {
        $tickets = SupportTicket::where('vendor_id', $request->user()->id)->get();

        return response()->json([
            'success' => true,
            'tickets' => $tickets
        ]);
    }

    public function createTicket(Request $request)
{
    $request->validate([
        'message' => 'required|string|max:255'
    ]);

    $ticket = SupportTicket::create([
        'vendor_id' => $request->user()->id,
        'message' => $request->message,
        'status' => 'open',
        'response' => null
    ]);

    return response()->json([
        'success' => true,
        'ticket' => $ticket
    ]);
}

    public function clientGetTickets(Request $request)
{
    $tickets = SupportTicket::where('client_id', $request->user()->id)->get();

    return response()->json([
        'success' => true,
        'tickets' => $tickets
    ]);
}

public function clientCreateTicket(Request $request)
{
    $request->validate([
        'message' => 'required|string|max:255'
    ]);

    $ticket = SupportTicket::create([
        'client_id' => $request->user()->id,
        'message' => $request->message,
        'status' => 'open'
    ]);

    return response()->json([
        'success' => true,
        'ticket' => $ticket
    ]);
}

}
