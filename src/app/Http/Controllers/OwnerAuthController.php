<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\OwnerLoginRequest;
use Illuminate\Support\Facades\Auth;

class OwnerAuthController extends Controller
{
    // ログイン画面表示
    public function create()
    {
        return view('owner.owner-login');
    }

    // ログイン処理
    public function store(OwnerLoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('owner')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('owner.dashboard');
        }

        return back()->withErrors([
            'email' => 'メールアドレスまたはパスワードが正しくありません。',
        ])->onlyInput('email');
    }

    // ログアウト処理
    public function destroy(Request $request)
    {
        Auth::guard('owner')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('owner.login');
    }

    // ダッシュボード（仮）
    public function dashboard()
    {
        return view('owner.owner-dashboard');
    }
}
