<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Support\RealQualifiers;

/** Area admin. L'accesso è controllato dalle rotte: middleware auth e can:admin. */
class AdminController extends Controller
{
    public function index()
    {
        $tournament = Tournament::active();
        $qualifiers = $tournament ? new RealQualifiers($tournament) : null;

        return view('admin.index', [
            'tournament' => $tournament,
            'qualifiersStatus' => $qualifiers?->status,
            'hasQualifiers' => (bool) $qualifiers?->matches->isNotEmpty(),
        ]);
    }
}
