<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CategoryMaster;
use App\Models\Status_Master;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $category = CategoryMaster::with('statuses')->get();
        return view('category.index', compact('category'));
    }

    public function create()
    {
        return view('category.category', ['mode' => 'add']); 
    }

    public function store(Request $request)
    {
        $rules = [
            'categoryname' => 'required|string|unique:category_master,categoryname|max:150',
        ];        
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        try {

            CategoryMaster::create([
                'categoryname' => $request->categoryname,
            ]);
        
            return redirect()->route('category.list')
                ->with('message', 'Category created successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create category: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(string $id)
    {
        $category = CategoryMaster::findOrFail($id);
        $status = Status_Master::all();
        return view('category.category', [
            'category' => $category,
            'mode' => 'edit',
            'status' => $status
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'categoryname' => 'required|string|max:150',
            'status' => 'required|integer'
        ]);
        $validated['status'] = (int) $validated['status']; 

        CategoryMaster::where('id', $id)->update($validated);
        return redirect()->route('category.list')->with('message', 'Category updated successfully');
    }

    public function destroy(string $id)
    {
        DB::table('shikshaonline.category_master')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('category.list')
            ->with('message', 'Category successfully deleted with id ' . $id);
    }

}
