<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Owner;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\OwnerInvitationMail;
use App\Http\Requests\StoreOwnerRequest;

class OwnerController extends Controller
{
    public function create()
    {
        return view('admin.admin-owners-create');
    }

    // 登録処理
    public function store(StoreOwnerRequest $request)
    {

        // 仮パスワードを生成
        $tempPassword = Str::random(10);

        $owner = Owner::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($tempPassword),
        ]);

        // 💌 招待メール送信
        Mail::to($owner->email)->send(new OwnerInvitationMail($owner, $tempPassword));

        return redirect()
            ->route('admin.owners.create')
            ->with('success', '店舗代表者を登録し、招待メールを送信しました。');
    }

    public function index()
    {
        $owners = Owner::select('id', 'name', 'email')->get();

        return view('admin.admin-owners-index', compact('owners'));
    }
}
