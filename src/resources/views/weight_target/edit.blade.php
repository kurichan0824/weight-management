@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-purple text-white">
                <h5 class="mb-0"><i class="bi bi-bullseye"></i> 目標体重設定</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('weight_target.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="target_weight" class="form-label">目標体重 (kg)</label>
                        <input type="number" step="0.1"
                               class="form-control @error('target_weight') is-invalid @enderror"
                               id="target_weight" name="target_weight"
                               value="{{ old('target_weight', $target->target_weight ?? '') }}">
                        @error('target_weight')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-purple">更新</button>
                        <a href="{{ route('weight_logs.index') }}" class="btn btn-outline-secondary">戻る</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
