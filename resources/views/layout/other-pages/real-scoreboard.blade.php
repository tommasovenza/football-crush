@extends('layout.home')

@section('page_title')
Il tabellone
@endsection

@section('content')
<table cellpadding="0" style="border-style:none;font-size:90%;border-collapse:separate;border-spacing:0;margin:1em 2em 1em 1em">
    <tbody>
        <tr>
            {{-- Table Header Matches --}}
            <td></td>
            <td colspan="3" style="text-align:center;border:1px solid #aaa;background-color:#f2f2f2">Ottavi di finale
            </td>
            <td></td>
            <td></td>
            <td colspan="3" style="text-align:center;border:1px solid #aaa;background-color:#f2f2f2">Quarti di finale
            </td>
            <td></td>
            <td></td>
            <td colspan="3" style="text-align:center;border:1px solid #aaa;background-color:#f2f2f2">Semifinali
            </td>
            <td></td>
            <td></td>
            <td colspan="3" style="text-align:center;border:1px solid #aaa;background-color:#f2f2f2">Finale
            </td>
            <td></td>
        </tr>
        {{-- Nothing special --}}
        <tr>
            <td style="width:1px"></td>
            <td style="width:28px"></td>
            <td style="width:190px;height:7px"></td>
            <td style="width:35px"></td>
            <td style="width:5px"></td>
            <td style="width:5px"></td>
            <td style="width:28px"></td>
            <td style="width:190px;height:7px"></td>
            <td style="width:35px"></td>
            <td style="width:5px"></td>
            <td style="width:5px"></td>
            <td style="width:28px"></td>
            <td style="width:190px;height:7px"></td>
            <td style="width:35px"></td>
            <td style="width:5px"></td>
            <td style="width:5px"></td>
            <td style="width:28px"></td>
            <td style="width:190px;height:7px"></td>
            <td style="width:35px"></td>
            <td style="width:1px"></td>
        </tr>
        <tr>
            <td></td>
            {{-- first team group b --}}
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">
                <div class="flex justify-items-center items-center">
                    <img style="width: 100%; height: 22px; object-fit: contain;" src="{{ asset("/images/flags/{$first_group_b->team_name}.png")}}" alt="{{ $first_group_b->team_name }}" /> <div class="name">{{ ucfirst($first_group_b->team_name) }}</div>
                </div>
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
                {{-- <form action="" class="form">
                    <div class="input-goal">
                        <input type="number" name="" id="" class="input-goal">
                    </div>
                </form> --}}
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td colspan="5" style="border-style:solid;border-width:0;border-color:black"></td>
            <td rowspan="3" colspan="5" style="border-style:solid;border-width:0;border-color:black"></td>
            <td rowspan="7" colspan="5" style="border-style:solid;border-width:0;border-color:black"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">3A/D/E/F
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">{{ $first_group_a->team_name }}
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px;border-right-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">2C
                {{ $second_group_c->team_name }}
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td></td>
            <td rowspan="2" colspan="3"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">1F
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px;border-right-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">3A/B/C
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px;border-right-width:2px"></td>
            <td rowspan="3"></td>
            <td rowspan="6" colspan="3"></td>
            <td rowspan="3" style="border-style:solid;border-width:0;border-color:black;border-right-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">2D
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">2E
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td colspan="5" style="border-style:solid;border-width:0;border-color:black"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">1E
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td colspan="5" style="border-style:solid;border-width:0;border-color:black"></td>
            <td rowspan="3"></td>
            <td rowspan="3" style="border-style:solid;border-width:0;border-color:black;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">3A/B/C/D
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td rowspan="7"></td>
            <td rowspan="7" colspan="3"></td>
            <td rowspan="7" style="border-style:solid;border-width:0;border-color:black"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">1D
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px;border-right-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">2F
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td></td>
            <td rowspan="2" colspan="3"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px;border-right-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">1C
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">3D/E/F
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px;border-right-width:2px"></td>
            <td rowspan="3" colspan="5" style="border-style:solid;border-width:0;border-color:black"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:1px">2A
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:1px;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-bottom-width:2px;border-right-width:2px"></td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">&nbsp;
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="background-color:#f9f9f9;padding:0 2px;border:1px solid #aaa;border-top-width:0">2B
            </td>
            <td style="text-align:center;background-color:#f9f9f9;border-color:#aaa;border-style:solid;border-top-width:0;border-left-width:0;border-right-width:1px;border-bottom-width:1px">
            </td>
            <td style="border-style:solid;border-width:0;border-color:black;border-top-width:2px"></td>
            <td colspan="5" style="border-style:solid;border-width:0;border-color:black"></td>
        </tr>
    </tbody>
</table>
@endsection