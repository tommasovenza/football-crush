<?php

namespace App\Http\Controllers;

use App\Models\GroupA;
use App\Models\GroupB;
use App\Models\GroupC;
use App\Models\GroupD;
use App\Models\GroupE;
use App\Models\GroupF;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CreateRealScoreboard extends Controller
{
    //
    public function getTableData()
    {
        $first_group_b = $this->insertFirstTeamGroupB();
        // dd($first_group_b);

        $first_group_a = $this->insertFirstTeamGroupA();

        $second_group_c = $this->insertSecondTeamGroupC();

        $test = $this->rankingBestThird();


        // 
        return view(
            'layout.other-pages.real-scoreboard',
            compact(
                'first_group_b',
                'first_group_a',
                'second_group_c'
            )
        );
    }

    public function rankingBestThird()
    {
        $groups = ['A', 'B', 'C', 'D', 'E', 'F'];
        $array_thirds = [];

        foreach ($groups as $group) {
            // 
            $modelName = 'App\Models\Group' . $group;
            // query
            $third = $modelName::query()
                ->orderBy('points', 'desc')
                ->orderByRaw('COALESCE(goal_difference, 0) DESC')
                ->orderByRaw('COALESCE(goals_scored, 0) DESC')
                ->get()[2];

            array_push($array_thirds, $third);
        }

        $teams_collection = new Collection($array_thirds);

        $ranked_third_places = $teams_collection->sortByDesc(function ($team) {
            return [
                'points' => $team->points,
                'goal_difference' => $team->goal_difference ?? 0,
                'goals_scored' => $team->goals_scored ?? 0,
            ];
        });

        return view('layout.groups.best-thirds.thirds', compact('ranked_third_places'));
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
