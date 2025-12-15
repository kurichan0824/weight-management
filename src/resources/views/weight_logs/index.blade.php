@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <!-- 統計情報 -->
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-label">目標体重</div>
            <div class="stat-value text-primary">
                {{ $target->target_weight ?? '未設定' }}kg
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-label">現在体重</div>
            <div class="stat-value text-success">
                {{ $currentWeight ?? '未登録' }}kg
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-label">体重差</div>
            <div class="stat-value {{ $weightDifference > 0 ? 'text-danger' : 'text-success' }}">
                {{ $weightDifference > 0 ? '+' : '' }}{{ number_format($weightDifference, 1) }}kg
            </div>
        </div>
    </div>
</div>

<!-- 検索機能 -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('weight_logs.search') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label">開始日</label>
                <input type="date" class="form-control" id="start_date" name="start_date">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">終了日</label>
                <input type="date" class="form-control" id="end_date" name="end_date">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="btn-group w-100">
                    <button type="submit" class="btn btn-purple">
                        <i class="bi bi-search"></i> 検索
                    </button>
                    <a href="{{ route('weight_logs.index') }}" class="btn btn-outline-secondary">
                        リセット
                    </a>
                </div>
            </div>
        </form>

        @if(isset($searchMode) && $searchMode)
            <div class="mt-3">
                <small class="text-muted">
                    {{ $startDate }}〜{{ $endDate }}の検索結果 {{ $searchCount }}件
                </small>
            </div>
        @endif
    </div>
</div>

<!-- データ追加ボタン -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>体重記録一覧</h4>
    <button class="btn btn-purple" data-bs-toggle="modal" data-bs-target="#createModal">
        <i class="bi bi-plus-circle"></i> データを追加
    </button>
</div>

<!-- 体重記録一覧テーブル -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>日付</th>
                        <th>体重</th>
                        <th>摂取カロリー</th>
                        <th>運動時間</th>
                        <th>運動内容</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr class="hover-effect">
                        <td>{{ \Carbon\Carbon::parse($log->date)->format('Y/m/d') }}</td>
                        <td>{{ $log->weight }}kg</td>
                        <td>{{ $log->calories }}cal</td>
                        <td>{{ $log->exercise_time }}</td>
                        <td>{{ Str::limit($log->exercise_content, 20) }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('weight_logs.edit', $log) }}"
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('weight_logs.destroy', $log) }}"
                                      method="POST"
                                      onsubmit="return confirm('削除しますか？')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            記録がありません。「データを追加」ボタンから登録してください。
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ページネーション -->
        {{ $logs->links() }}
    </div>
</div>

<!-- 登録モーダル -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">体重記録を追加</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('weight_logs.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="date" class="form-label">日付</label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror"
                               id="date" name="date" value="{{ old('date', date('Y-m-d')) }}">
                        @error('date')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="weight" class="form-label">体重 (kg)</label>
                        <input type="number" step="0.1" class="form-control @error('weight') is-invalid @enderror"
                               id="weight" name="weight" value="{{ old('weight') }}">
                        @error('weight')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="calories" class="form-label">摂取カロリー (cal)</label>
                        <input type="number" class="form-control @error('calories') is-invalid @enderror"
                               id="calories" name="calories" value="{{ old('calories') }}">
                        @error('calories')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="exercise_time" class="form-label">運動時間</label>
                        <input type="time" class="form-control @error('exercise_time') is-invalid @enderror"
                               id="exercise_time" name="exercise_time" value="{{ old('exercise_time') }}">
                        @error('exercise_time')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="exercise_content" class="form-label">運動内容</label>
                        <textarea class="form-control @error('exercise_content') is-invalid @enderror"
                                  id="exercise_content" name="exercise_content" rows="2">{{ old('exercise_content') }}</textarea>
                        @error('exercise_content')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-purple">登録</button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">戻る</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
