<!-- resources/views/weight_logs/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark">
                <i class="bi bi-plus-circle text-purple"></i> Weight Logを追加
            </h3>
            <a href="{{ route('weight_logs.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> 戻る
            </a>
        </div>
        
        
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="card-title text-muted mb-1">目標体重</h5>
                        <h2 class="fw-bold text-primary">{{ $targetWeight ?? '45.0' }} kg</h2>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('weight_target.edit') }}" class="btn btn-outline-purple">
                            <i class="bi bi-gear"></i> 設定変更
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> 新しい記録を入力</h5>
            </div>
            
            <div class="card-body">
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                
                <form action="{{ route('weight_logs.store') }}" method="POST">
                    @csrf
                    
                    
                    <div class="mb-4">
                        <label for="date" class="form-label">
                            <i class="bi bi-calendar"></i> 日付 <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               class="form-control form-control-lg @error('date') is-invalid @enderror"
                               id="date" 
                               name="date" 
                               value="{{ old('date', date('Y-m-d')) }}"
                               required>
                        @error('date')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- 体重入力 -->
                    <div class="mb-4">
                        <label for="weight" class="form-label">
                            <i class="bi bi-speedometer2"></i> 体重 (kg) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-lg">
                            <input type="number" 
                                   step="0.1"
                                   class="form-control @error('weight') is-invalid @enderror"
                                   id="weight" 
                                   name="weight" 
                                   value="{{ old('weight') }}"
                                   placeholder="例：60.5"
                                   required>
                            <span class="input-group-text">kg</span>
                        </div>
                        @error('weight')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-4">
                        <label for="calories" class="form-label">
                            <i class="bi bi-fire"></i> 摂取カロリー (cal) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-lg">
                            <input type="number" 
                                   class="form-control @error('calories') is-invalid @enderror"
                                   id="calories" 
                                   name="calories" 
                                   value="{{ old('calories') }}"
                                   placeholder="例：1800"
                                   required>
                            <span class="input-group-text">cal</span>
                        </div>
                        @error('calories')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-4">
                        <label for="exercise_time" class="form-label">
                            <i class="bi bi-clock"></i> 運動時間 <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-lg">
                            <input type="time" 
                                   class="form-control @error('exercise_time') is-invalid @enderror"
                                   id="exercise_time" 
                                   name="exercise_time" 
                                   value="{{ old('exercise_time') }}"
                                   required>
                            <span class="input-group-text">時間:分</span>
                        </div>
                        @error('exercise_time')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    
                    <div class="mb-4">
                        <label for="exercise_content" class="form-label">
                            <i class="bi bi-text-paragraph"></i> 運動内容
                        </label>
                        <textarea class="form-control @error('exercise_content') is-invalid @enderror"
                                  id="exercise_content" 
                                  name="exercise_content" 
                                  rows="3"
                                  placeholder="例：ランニング5km、筋トレ30分">{{ old('exercise_content') }}</textarea>
                        @error('exercise_content')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                        <div class="form-text">120文字以内で入力してください</div>
                    </div>
                    
                    <!-- 送信ボタン -->
                    <div class="d-grid gap-2 mt-5">
                        <button type="submit" class="btn btn-purple btn-lg py-3">
                            <i class="bi bi-check-circle"></i> 登録する
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        
        <div class="mt-4 text-center text-muted small">
            <p>Made with <i class="bi bi-heart-fill text-danger"></i> by PIGLy Team</p>
        </div>
    </div>
</div>
@endsection