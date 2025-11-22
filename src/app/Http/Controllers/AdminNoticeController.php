<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Favorite;
use App\Mail\NoticeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class AdminNoticeController extends Controller
{
    public function index()
    {
        return view('admin.admin-notice');
    }

    public function send(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // お気に入り登録のあるユーザーを取得（重複しない）
        $userIds = Favorite::select('user_id')->distinct()->pluck('user_id');
        $users = User::whereIn('id', $userIds)->get();

        foreach ($users as $user) {
            Mail::to($user->email)->send(new NoticeMail($request->subject, $request->message));
        }

        return redirect()->back()->with('success', 'お知らせメールを送信しました。');
    }
}
