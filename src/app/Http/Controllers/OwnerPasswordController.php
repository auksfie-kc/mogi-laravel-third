<?php

namespace App\Http\Controllers;

use App\Http\Requests\OwnerPasswordRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class OwnerPasswordController extends Controller
{
    // パスワード変更フォーム表示
    public function edit()
    {
        return view('owner.owner-password');
    }

    // パスワード変更処理
    public function update(OwnerPasswordRequest $request)
    {

        $owner = Auth::guard('owner')->user();
        $owner->password = Hash::make($request->password);
        $owner->save();

        return redirect()->route('owner.dashboard')->with('success', 'パスワードを変更しました。');
    }
}
