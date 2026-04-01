<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Library;
use App\Models\Review;
use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    // ① 画面を「表示する」ための窓口（GET）
    public function borrowingForm($id) // ← URLの {id} を直接受け取ります
    {
        $library = Library::find($id);
        return view('library.borrow', ['library' => $library]);
    }

    // ② ボタンを押して「保存する」ための窓口（POST）
    public function borrow(Request $request) // ← フォームの中身を $request で受け取ります
    {
        // 1. 本の持ち主を更新
        $library = Library::find($request->id);
        $library->user_id = Auth::id();
        $library->save();

        // 2. ログを保存
        $log = new Log();
        $log->library_id = $request->id;
        $log->user_id = Auth::id();
        $log->rent_date = Carbon::now();
        // ★ここ！画面のinput（name="return_due_date"）から値をもらう
        $log->return_due_date = $request->return_due_date;
        $log->return_date = null;
        $log->save();

        return redirect("/library/index");
    }

    // 本の一覧を表示する窓口
    public function index()
    {
        // 1. 本の一覧を取得
        $libraries = Library::withAvg('reviews', 'rating')->get();
        
        // 2. ★超重要：いまログインしているユーザー情報を取得して変数に入れる
        $user = Auth::user();

        // 3. 画面に「libraries」と「user」の両方を手渡す
        return view('library.index', [
            'libraries' => $libraries,
            'user' => $user
        ]);
    }

    public function returnBook(Request $request)
    {
        $library = Library::find($request->id);
        $library->user_id = 0;
        $library->save();

        $sql = Log::query();
        $sql->where("user_id", Auth::id());
        $sql->where("library_id", $request->id);
        $sql->orderBy("rent_date", "desc");
        $log = $sql->first();
        $log->return_date = Carbon::now();
        $log->save();

        return redirect("/library/index");
    }
    public function history()
    {
        $logs = Log::where("user_id", Auth::id())->get();

        return view("library.borrowHistory", ["logs" => $logs]);
    }

    public function show($id)
    {
        // レビューとその投稿者も一緒に取得
        $library = Library::with('reviews.user')->withAvg('reviews', 'rating')->findOrFail($id);
        
        // ログインユーザーを取得
        $user = Auth::user();
        
        // 詳細画面のビューにデータを渡す
        return view('library.show', compact('library', 'user'));
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        Review::create([
            'library_id' => $id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'レビューを投稿しました');
    }
}