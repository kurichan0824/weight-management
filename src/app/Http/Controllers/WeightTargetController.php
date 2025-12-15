<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WeightTarget;

class WeightTargetController extends Controller
{
    public function edit()
    {
        // ログインユーザーの目標体重を取得
        $target = WeightTarget::where("user_id", auth()->id())->first();

        // なければ新規作成（ビュー用）
        if (!$target) {
            $target = new WeightTarget();
            $target->target_weight = 60.0; // デフォルト値
        }

        return view("weight_target.edit", compact("target"));
    }

    public function update(Request $request)
    {
        $request->validate([
            "target_weight" => "required|numeric|min:30|max:200"
        ]);

        WeightTarget::updateOrCreate(
            ["user_id" => auth()->id()],
            ["target_weight" => $request->target_weight]
        );

        return redirect("/weight_logs")->with("success", "目標体重を更新しました");
    }
}
