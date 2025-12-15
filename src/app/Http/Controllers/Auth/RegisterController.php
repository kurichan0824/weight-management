<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * 会員登録画面を表示
     */
    public function showRegisterForm()
    {
        return view('auth.register');  // 後でビューを作成
    }

    /**
     * 会員登録処理
     */
    public function register(RegisterRequest $request)
    {
        // バリデーションはRegisterRequestで自動的に行われます

        // ユーザー作成
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),  // パスワードをハッシュ化
        ]);

        // 作成したユーザーでログイン
        Auth::login($user);

        // 初期体重登録画面へリダイレクト
        return redirect()->route('weight.register.form');
    }
}
