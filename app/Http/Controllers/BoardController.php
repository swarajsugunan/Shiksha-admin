<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Board;
use App\Models\CategoryMaster;
use App\Models\Status_Master;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::with('categories','statuses')->get();
        return view('board.index', compact('boards'));
    }

    public function create()
    {
        $category = CategoryMaster::where('status',1)->get();
        return view('board.board', ['mode' => 'add', 'category' => $category,'board'=>null]); 
    }

    public function store(Request $request)
    {
        $rules = [
            'boardname' => 'required|string|unique:board_master,boardname|max:150',
            'category' => 'required|integer|exists:category_master,id|max:100', 
        ];        
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        try {
    
            $result = DB::select('CALL shikshaonline.create_board(?, ?)', [
                $request->boardname,
                $request->category,
            ]);
    
            return redirect()->route('board.list')
                ->with('message', 'Board created successfully');
        } catch (\Exception $e) {
            
            return redirect()->back()
                ->with('error', 'Failed to create Board: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(string $id)
    {
        $boards = Board::findOrFail($id);
        $category = CategoryMaster::all();
        $status = Status_Master::all();
        return view('board.board', [
            'board' => $boards,
            'mode' => 'edit',
            'category' => $category,
            'status' => $status 
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'boardname' => 'required|string|max:150',
            'category' => 'required|integer|max:100', 
            'status' => 'required|integer'
        ]);
        $validated['status'] = $validated['status'];        
        DB::table('board_master')->where('id', $id)->update($validated);
        return redirect()->route('board.list')->with('message', 'Board updated successfully');
    }

    public function destroy(string $id)
    {
        DB::table('shikshaonline.board_master')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('board.list')
            ->with('message', 'Board successfully deleted with id ' . $id);
    }
}
