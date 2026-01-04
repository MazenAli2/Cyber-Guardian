<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function print(Incident $incident)
    {
        // Authorization: Admin or Owner
        if (!auth()->user()->is_admin && auth()->id() !== $incident->user_id) {
            abort(403);
        }

        $incident->load(['messages.user', 'user']);

        return view('reports.print', compact('incident'));
    }
}
