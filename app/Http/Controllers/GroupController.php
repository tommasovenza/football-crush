<?php

namespace App\Http\Controllers;

use App\Models\GroupA;
use App\Models\GroupB;
use App\Models\GroupC;
use App\Models\GroupD;
use App\Models\GroupE;
use App\Models\GroupF;
// use Illuminate\Http\Request;

class GroupController extends Controller
{
    //
    public function show_group_a()
    {
        // Insert data order by point
        $data_group_a = GroupA::query()
            ->orderBy('points', 'desc')
            ->orderByRaw('COALESCE(goal_difference, 0) DESC')
            ->orderByRaw('COALESCE(goals_scored, 0) DESC')
            ->get();
        // return view
        return view('layout.groups.group-a.index', compact('data_group_a'));
    }

    public function show_group_b()
    {
        $data_group_b = GroupB::query()
            ->orderBy('points', 'desc')
            ->orderByRaw('COALESCE(goal_difference, 0) DESC')
            ->orderByRaw('COALESCE(goals_scored, 0) DESC')
            ->get();
        // return
        return view('layout.groups.group-b.index', compact('data_group_b'));
    }

    public function show_group_c()
    {
        $data_group_c = GroupC::query()
            ->orderBy('points', 'desc')
            ->orderByRaw('COALESCE(goal_difference, 0) DESC')
            ->orderByRaw('COALESCE(goals_scored, 0) DESC')
            ->get();
        // return view
        return view('layout.groups.group-c.index', compact('data_group_c'));
    }

    public function show_group_d()
    {
        $data_group_d = GroupD::query()
            ->orderBy('points', 'desc')
            ->orderByRaw('COALESCE(goal_difference, 0) DESC')
            ->orderByRaw('COALESCE(goals_scored, 0) DESC')
            ->get();
        // return view
        return view('layout.groups.group-d.index', compact('data_group_d'));
    }

    public function show_group_e()
    {
        $data_group_e = GroupE::query()
            ->orderBy('points', 'desc')
            ->orderByRaw('COALESCE(goal_difference, 0) DESC')
            ->orderByRaw('COALESCE(goals_scored, 0) DESC')
            ->get();
        // return view
        return view('layout.groups.group-e.index', compact('data_group_e'));
    }

    public function show_group_f()
    {
        $data_group_f = GroupF::query()
            ->orderBy('points', 'desc')
            ->orderByRaw('COALESCE(goal_difference, 0) DESC')
            ->orderByRaw('COALESCE(goals_scored, 0) DESC')
            ->get();
        // return view
        return view('layout.groups.group-f.index', compact('data_group_f'));
    }
}
