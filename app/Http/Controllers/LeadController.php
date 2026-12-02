<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppLead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $source = $request->query('source');

        $leads = WhatsAppLead::query()
            ->when($source, fn ($query) => $query->where('source', $source))
            ->latest()
            ->paginate(50)
            ->withQueryString();

        return view('internal.leads', [
            'leads' => $leads,
            'source' => $source,
            'total' => WhatsAppLead::count(),
            'today' => WhatsAppLead::whereDate('created_at', today())->count(),
        ]);
    }
}
