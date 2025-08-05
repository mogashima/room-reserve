<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{

    // ログイン処理
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['login_id' => $credentials['login_id'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            return response()->json([
                'message' => 'ログイン成功',
                'user' => Auth::user(),
            ]);
        }

        return $this->responseJson([
            'message' => '認証エラー',
        ], 401);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->responseJson(['message' => 'ログアウトしました']);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'login_id' => ['required', 'string', 'unique:users,login_id'],
            'email' => ['required', 'email', 'unique:users,email'],
            'name' => 'required|string',
            'password' => ['required', 'confirmed', 'min:8'], // password_confirmationも必須
        ]);

        $user = User::create([
            'login_id' => $validated['login_id'],
            'email' => $validated['email'],
            'name' => $validated['name'],
            'password' => bcrypt($validated['password']),
        ]);

        return $this->responseJson([
            'message' => 'ユーザー登録成功',
            'user' => $user,
        ]);
    }
}
