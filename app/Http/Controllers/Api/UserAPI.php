<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserAPI extends Controller
{
    public function index()
    {
        $allData = User::all(['name', 'email']);

        return response()->json($allData);
    }
}
