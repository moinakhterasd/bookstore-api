<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Get all users.
     *
     * GET /api/users
     */
    public function index()
    {
        $users = User::with('books')->get();

        return response()->json([
            'message' => 'Users fetched successfully',
            'data'    => $users,
        ], 200);
    }

    /**
     * Get a single user by ID.
     *
     * GET /api/users/{id}
     */
    public function show($id)
    {
        $user = User::with('books')->find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'message' => 'User fetched successfully',
            'data'    => $user,
        ], 200);
    }

    /**
     * Update a user.
     *
     * PUT /api/users/{id}
     */
    public function update(Request $req, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $validator = Validator::make($req->all(), [
            'name'     => 'sometimes|required|string|max:255',
            'email'    => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        if ($req->has('name')) {
            $user->name = $req->name;
        }
        if ($req->has('email')) {
            $user->email = $req->email;
        }
        if ($req->has('password')) {
            $user->password = Hash::make($req->password);
        }

        $user->save();

        return response()->json([
            'message' => 'User updated successfully',
            'data'    => $user,
        ], 200);
    }

    /**
     * Delete a user.
     *
     * DELETE /api/users/{id}
     */
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
            'data'    => $user,
        ], 200);
    }
}
