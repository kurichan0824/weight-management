<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WeightLogRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'date' => 'required|date',
            'weight' => [
                'required',
                'numeric',
                'regex:/^\d{1,4}(\.\d{1})?$/',
            ],
            'calories' => 'required|integer',
            'exercise_time' => 'required',
            'exercise_content' => 'nullable|max:120',
        ];
    }

    public function messages()
    {
        return [
            'date.required' => '日付は必須です。',
            'date.date' => '有効な日付を入力してください。',
            'weight.required' => '体重は必須です。',
            'weight.numeric' => '体重は数値で入力してください。',
            'weight.regex' => '体重は最大4桁の整数と1桁の小数で入力してください（例：65.5）。',
            'calories.required' => '摂取カロリーは必須です。',
            'calories.integer' => '摂取カロリーは整数で入力してください。',
            'exercise_time.required' => '運動時間は必須です。',
            'exercise_content.max' => '運動内容は120文字以内で入力してください。',
        ];
    }
}