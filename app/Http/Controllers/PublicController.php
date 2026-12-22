<?php

namespace App\Http\Controllers;

use App\Models\Tournament;

/** Pagine visibili senza login. */
class PublicController extends Controller
{
    public function rules()
    {
        $tournament = Tournament::active()?->loadCount('groups');

        return view('public.rules', ['tournament' => $tournament]);
    }
}
