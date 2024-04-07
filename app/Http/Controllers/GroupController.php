<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GroupController extends Controller
{
    //

    public function show_group_a()
    {
        return view('layout.groups.group-a.index');
    }

    public function show_group_b()
    {
        return view('layout.groups.group-b.index');
    }

    public function show_group_c()
    {
        return view('layout.groups.group-c.index');
    }

    public function show_group_d()
    {
        return view('layout.groups.group-d.index');
    }

    public function show_group_e()
    {
        return view('layout.groups.group-e.index');
    }

    public function show_group_f()
    {
        return view('layout.groups.group-f.index');
    }
}
