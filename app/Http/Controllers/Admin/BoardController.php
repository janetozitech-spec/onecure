<?php

namespace App\Http\Controllers\Admin;

use App\Models\Board;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\DynamicCompression;
use App\Models\DynamicComprSetting;
use App\Http\Controllers\Controller;

class BoardController extends Controller
{
    public function index()
    {
        $pageTitle    = 'Manage Board';
        $emptyMessage = 'No board found';
        $boards       = DynamicComprSetting::paginate(getPaginate());
        return view('admin.board.new_index', compact('pageTitle', 'emptyMessage', 'boards'));
    }

    // public function create(Request $request, $id = 0)
    // {
    //     hasPermission('3.1', $id == null);
    //     hasPermission('3.2', $id > 0);

    //     $request->validate([
    //         'name'        => 'required|string|unique:boards,name,' . $id,
    //         'matrix'      => 'required|integer|in:1,2,3',
    //         'board_bonus' => 'required|numeric|min:0',
    //         // 'level'       => 'required|integer|in:1,2,3,4,5,6|unique:boards,level,' . $id,
    //         'award'       => 'required_if:level:1,2,3',
    //     ]);
    //     if ($id) {
    //         $board   = Board::findOrFail($id);
    //         $message = "Board updated successfully";
    //     } else {
    //         $board   = new Board();
    //         $message = "Board created successfully";
    //     }

    //     // $mans     = 0;
    //     // $levelMan = 0;
    //     // for ($i = 0; $i < $request->matrix; $i++) {
    //     //     $levelMan = ($levelMan == 0 ? 1 : $levelMan) * 2;
    //     //     $mans += $levelMan;
    //     // }

    //     $board->name        = $request->name;
    //     // $board->total_refs  = $mans;
    //     $board->matrix      = $request->matrix;
    //     $board->board_bonus = $request->board_bonus;
    //     // $board->level       = $request->level;
    //     $board->award       = $request->award;
    //     $board->save();

    //     $notify[] = ['success', $message];

    //     return back()->withNotify($notify);
    // }
    public function create(Request $request, $id = 0)
    {
        hasPermission('3.1', $id == null);
        hasPermission('3.2', $id > 0);

        $request->validate([
            'name'        => 'required|string|unique:boards,name,' . $id,
            'matrix'      => 'required|integer|in:1,2,3',
            // 'level'       => 'required|integer|in:1,2,3,4,5,6|unique:boards,level,' . $id,
            'award'       => 'required_if:level:1,2,3',
        ]);
        $member_count = 0;
        if ($request->matrix == 2) {
            $member_count = 6;
        }
        if ($request->matrix == 1) {
            $member_count = 2;
        }
        if ($request->matrix == 3) {
            $member_count = 14;
        }
        if ($id) {
            $board   = DynamicComprSetting::findOrFail($id);
            $message = "Board updated successfully";
        } else {
            $board   = new DynamicComprSetting();
            $message = "Board created successfully";
        }

        // $mans     = 0;
        // $levelMan = 0;
        // for ($i = 0; $i < $request->matrix; $i++) {
        //     $levelMan = ($levelMan == 0 ? 1 : $levelMan) * 2;
        //     $mans += $levelMan;
        // }

        $board->name        = $request->name;
        // $board->total_refs  = $mans;
        $board->matrix      = $request->matrix;
        $board->name_slug = Str::slug($request->name);
        $board->member_count = $member_count;
        $board->bonus_per_member = $request->bonus_per_member;
        $board->bonus_per_stage = $request->bonus_per_stage;
        $board->save();

        $notify[] = ['success', $message];

        return back()->withNotify($notify);
    }

    public function deleteBoard($id)
    {
        $board         = DynamicComprSetting::findOrFail($id);
        if (!$board) {
            $notify[] = ['error', "Board not found"];
            return back()->withNotify($notify);
        }
        $board->delete();
        $notify[] = ['success', "Board deleted successfully"];

        return back()->withNotify($notify);
    }
    public function status($id)
    {
        $board         = Board::findOrFail($id);
        $board->status = $board->status == 1 ? 0 : 1;
        $board->save();

        $notify[] = ['success', "Status updated successfully"];

        return back()->withNotify($notify);
    }

    public function bonus($id)
    {
        $board        = DynamicComprSetting::findOrFail($id);
        $pageTitle    = $board->name . ' ' . "Board bonus";
        $emptyMessage = 'No board found';
        return view('admin.board.new_bonus', compact('board', 'pageTitle', 'emptyMessage'));
    }

    // public function bonusStore(Request $request, $id)
    // {
    //     $request->validate([
    //         'bonus' => 'required|array',
    //     ]);

    //     $board        = Board::findOrFail($id);
    //     $board->bonus = $request->bonus;
    //     $board->save();

    //     $notify[] = ['success', "Bonus updated successfully"];

    //     return back()->withNotify($notify);
    // }
    public function bonusStore(Request $request, $id)
    {
        $request->validate([
            'bonus' => 'required',
        ]);
        if (count(explode('|', $request->bonus)) > 3) {
            $notify[] = ['error', "Number of levels exceeded"];
            return back()->withNotify($notify);
        }
        $board        = DynamicComprSetting::findOrFail($id);
        $board->level_bonus = $request->bonus;
        $board->save();

        $notify[] = ['success', "Bonus updated successfully"];

        return back()->withNotify($notify);
    }
}
