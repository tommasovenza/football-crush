<?php

namespace App\Http\Controllers;

use App\Models\GroupA;
use App\Models\GroupB;
use App\Models\GroupC;
use Illuminate\Http\Request;

class CreateRealScoreboard extends Controller
{
    //

    public function getTableData()
    {
        $first_group_b = $this->insertFirstTeamGroupB();
        // dd($first_group_b);

        $first_group_a = $this->insertFirstTeamGroupA();

        $second_group_c = $this->insertSecondTeamGroupC();
        // 
        return view('layout.other-pages.real-scoreboard', compact('first_group_b', 'first_group_a', 'second_group_c'));
    }

    public function insertFirstTeamGroupA()
    {
        $first_group_a = GroupA::query()
            ->orderBy('points', 'desc')
            ->orderByRaw('COALESCE(goal_difference, 0) DESC')
            ->orderByRaw('COALESCE(goals_scored, 0) DESC')
            ->first();
        return $first_group_a;
    }

    public function insertFirstTeamGroupB()
    {
        $first_group_b = GroupB::query()
            ->orderBy('points', 'desc')
            ->orderByRaw('COALESCE(goal_difference, 0) DESC')
            ->orderByRaw('COALESCE(goals_scored, 0) DESC')
            ->first();
        return $first_group_b;
    }

    public function insertSecondTeamGroupC()
    {
        $second_group_c = GroupC::query()
            ->orderBy('points', 'desc')
            ->orderByRaw('COALESCE(goal_difference, 0) DESC')
            ->orderByRaw('COALESCE(goals_scored, 0) DESC')
            ->get()[1];
        return $second_group_c;
    }
}
