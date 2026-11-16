<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'وارد کردن نام الزامی است.',
            'username.required' => 'وارد کردن یوزرنیم الزامی است.',
            'username.unique' => 'این یوزرنیم قبلاً ثبت شده است.',
            'password.required' => 'وارد کردن رمز عبور الزامی است.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = new User;
        $user->role = 'User';
        $user->username = $req->username;
        $user->password = Hash::make($req->password);
        $user->save();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'user registered',
        ], 201);
    }
    public function login(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'username' => 'required|string',
            'password' => 'required|min:8',
        ], [
            'username.required' => 'وارد کردن یوزرنیم الزامی است.',
            'password.required' => 'وارد کردن رمز عبور الزامی است.',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('username', $req->username)->first();

        if (!$user || !Hash::check($req->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'یوزرنیم یا رمز عبور اشتباه است.'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token
        ], 201);
    }

    public function logout(Request $req)
    {
        $req->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'با موفقیت از حساب کاربری خارج شدید.'
        ]);
    }
    public function user(Request $req)
    {
        return response()->json([
            'success' => true,
            'user' => $req->user()
        ]);
    }
}
