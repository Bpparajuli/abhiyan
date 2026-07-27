<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Transport;
use Illuminate\Http\Request;

class TransportController extends Controller
{
    public function index(Request $request)
    {
        $query = Transport::active();

        if ($request->type) {
            $query->byType($request->type);
        }

        if ($request->from && $request->to) {
            $query->byRoute($request->from, $request->to);
        }

        $transports = $query->latest()->paginate(12);
        $types = Transport::active()->distinct()->pluck('type');

        return view('frontend.transports.index', compact('transports', 'types'));
    }

    public function show($id)
    {
        $transport = Transport::active()->findOrFail($id);
        return view('frontend.transports.show', compact('transport'));
    }
}
