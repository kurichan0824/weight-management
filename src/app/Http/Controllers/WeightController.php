<?php

namespace App\Http\Controllers;

use App\Http\Requests\WeightRegisterRequest;
use App\Models\Weight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WeightController extends Controller
{
    /**
     * 初期体重登録画面を表示
     */
    public function showRegisterForm()
    {
        return view('weight.register');
    }

    /**
     * 体重データを登録
     */
    public function register(WeightRegisterRequest $request)
    {
        // ユーザーの体重データを登録
        Weight::create([
            'user_id' => Auth::id(),
            'current_weight' => $request->current_weight,
            'target_weight' => $request->target_weight,
        ]);

         return redirect()->route('weight_logs.index');

    
    }
}
