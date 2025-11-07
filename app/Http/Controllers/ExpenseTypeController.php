<?php

namespace App\Http\Controllers;

use App\Models\ExpenseType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ExpenseTypeController extends Controller
{
    use AuthorizesRequests;
    
    public function index() 
    {
        return response()->json(ExpenseType::orderBy('name')->get());
    }

    public function store(Request $req)
    {
        $req->validate(['name'=>'required|string']);

        $data = ExpenseType::create($req->only('name','description'));
        
        return response()->json($data,201);
    }
}
