<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIGLy - 初期体重登録</title>
    <link href="<https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css>" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .register-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .logo {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #ff6b6b;
            margin-bottom: 30px;
        }
        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo">PIGLy</div>
        <h3 class="text-center mb-4">初期体重データ登録</h3>

        <form method="POST" action="{{ route('weight.register') }}">
            @csrf

            <!-- 現在の体重入力 -->
            <div class="mb-4">
                <label for="current_weight" class="form-label">現在の体重 (kg)</label>
                <input type="number" step="0.1" class="form-control @error('current_weight') is-invalid @enderror"
                       id="current_weight" name="current_weight" value="{{ old('current_weight') }}"
                       placeholder="例: 65.5">
                @error('current_weight')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- 目標の体重入力 -->
            <div class="mb-4">
                <label for="target_weight" class="form-label">目標の体重 (kg)</label>
                <input type="number" step="0.1" class="form-control @error('target_weight') is-invalid @enderror"
                       id="target_weight" name="target_weight" value="{{ old('target_weight') }}"
                       placeholder="例: 60.0">
                @error('target_weight')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- 登録ボタン -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">アカウント作成</button>
            </div>
        </form>
    </div>
</body>
</html>
