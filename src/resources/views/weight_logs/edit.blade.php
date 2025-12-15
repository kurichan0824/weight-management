@extends("layouts.app")

@section("content")
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">体重記録編集</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('weight_logs.update', $weightLog->id) }}" method="POST">
                @csrf
                @method("PUT")

                <div class="mb-3">
                    <label for="date" class="form-label">日付</label>
                    <input type="date" class="form-control" id="date" name="date"
                           value="{{ old('date', $weightLog->date->format('Y-m-d')) }}" required>
                </div>

                <div class="mb-3">
                    <label for="weight" class="form-label">体重 (kg)</label>
                    <input type="number" step="0.1" class="form-control" id="weight" name="weight"
                           value="{{ old('weight', $weightLog->weight) }}" required>
                </div>

                <div class="mb-3">
                    <label for="calories" class="form-label">摂取カロリー</label>
                    <input type="number" class="form-control" id="calories" name="calories"
                           value="{{ old('calories', $weightLog->calories) }}">
                </div>

                <div class="mb-3">
                    <label for="exercise_time" class="form-label">運動時間</label>
                    <input type="time" class="form-control" id="exercise_time" name="exercise_time"
                           value="{{ old('exercise_time', $weightLog->exercise_time) }}">
                </div>

                <div class="mb-3">
                    <label for="exercise_content" class="form-label">運動内容</label>
                    <input type="text" class="form-control" id="exercise_content" name="exercise_content"
                           value="{{ old('exercise_content', $weightLog->exercise_content) }}">
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">更新</button>
                    <a href="{{ route('weight_logs.index') }}" class="btn btn-secondary">キャンセル</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection