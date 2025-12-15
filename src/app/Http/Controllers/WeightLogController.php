<?php

namespace App\Http\Controllers;

use App\Models\WeightLog;
use App\Models\WeightTarget;
use App\Http\Requests\WeightLogRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WeightLogController extends Controller
{
    // 体重管理画面（一覧表示）
    public function index(Request $request)
    {
        $user = Auth::user();

        // 最新の目標体重
        $target = $user->weightTarget ?? null;

        // 最新の体重記録（現在体重として使用）
        $latestLog = $user->weightLogs()->latest('date')->first();
        $currentWeight = $latestLog ? $latestLog->weight : 0;

        // 体重差の計算
        $weightDifference = $latestLog && $target
            ? $currentWeight - $target->target_weight
            : 0;

        // 体重記録一覧（ページネーション：8件ずつ）
        $logs = $user->weightLogs()
            ->orderBy('date', 'desc')
            ->paginate(8);

        return view('weight_logs.index', compact(
            'target',
            'latestLog',
            'currentWeight',
            'weightDifference',
            'logs'
        ));
    }

    // 体重登録（GET）
    public function create()
    {
        $user = Auth::user();
        
        // 目標体重を取得
        $targetWeight = optional($user->weightTarget)->target_weight;
        
        return view('weight_logs.create', [
            'targetWeight' => $targetWeight
        ]);
    }

    // 体重登録（POST）
    public function store(WeightLogRequest $request)
    {
        $user = Auth::user();

        $user->weightLogs()->create([
            'date' => $request->date,
            'weight' => $request->weight,
            'calories' => $request->calories,
            'exercise_time' => $request->exercise_time,
            'exercise_content' => $request->exercise_content,
        ]);

        return redirect()->route('weight_logs.index')
            ->with('success', '体重を登録しました！');
    }

    // 詳細表示（えんぴつボタン）- 不要なら削除可
    public function show(WeightLog $weightLog)
    {
        // 権限チェック
        if ($weightLog->user_id !== Auth::id()) {
            abort(403);
        }

        return view('weight_logs.show', compact('weightLog'));
    }

    // 編集画面（えんぴつボタン）
    public function edit(WeightLog $weightLog)
    {
        if ($weightLog->user_id !== Auth::id()) {
            abort(403);
        }

        return view('weight_logs.edit', compact('weightLog'));
    }

    // 更新処理
    public function update(WeightLogRequest $request, WeightLog $weightLog)
    {
        if ($weightLog->user_id !== Auth::id()) {
            abort(403);
        }

        $weightLog->update($request->validated());

        return redirect()->route('weight_logs.index')
            ->with('success', '体重記録を更新しました！');
    }

    // 削除処理（ゴミ箱ボタン）
    public function destroy(WeightLog $weightLog)
    {
        if ($weightLog->user_id !== Auth::id()) {
            abort(403);
        }

        $weightLog->delete();

        return redirect()->route('weight_logs.index')
            ->with('success', '体重記録を削除しました！');
    }

    // 検索機能
    public function search(Request $request)
    {
        $user = Auth::user();
        
        // 統計情報用データも取得
        $target = $user->weightTarget ?? null;
        $latestLog = $user->weightLogs()->latest('date')->first();
        $currentWeight = $latestLog ? $latestLog->weight : 0;
        $weightDifference = $latestLog && $target
            ? $currentWeight - $target->target_weight
            : 0;
        
        $query = $user->weightLogs();

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $logs = $query->orderBy('date', 'desc')->paginate(8);
        $searchCount = $logs->total();

        return view('weight_logs.index', [
            'logs' => $logs,
            'target' => $target,
            'latestLog' => $latestLog,
            'currentWeight' => $currentWeight,
            'weightDifference' => $weightDifference,
            'searchMode' => true,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
            'searchCount' => $searchCount,
        ]);
    }
}