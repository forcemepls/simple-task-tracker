<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function getUser(int $id){
        $user = User::find($id);

        if ($user){
            return response()->json($user, 200);
        } else{
            return response()->json([
                'message' => 'Not found',
            ], 404);
        }
    }
}