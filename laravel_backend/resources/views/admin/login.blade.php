<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Let's Play Admin Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; margin: 0; padding: 0; }
        .card { width: 360px; margin: 80px auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 8px 30px rgba(0,0,0,.08); }
        h1 { margin-top: 0; font-size: 22px; }
        label { display: block; margin-top: 12px; font-size: 14px; }
        input { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #d0d7e2; border-radius: 8px; }
        button { margin-top: 16px; width: 100%; padding: 10px; border: 0; border-radius: 8px; background: #4f46e5; color: #fff; font-weight: 600; cursor: pointer; }
        .error { background: #fee2e2; color: #991b1b; padding: 8px; border-radius: 8px; margin-bottom: 8px; font-size: 13px; }
        .hint { font-size: 12px; color: #6b7280; margin-top: 10px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Let's Play Admin</h1>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Sign in</button>
    </form>

    <div class="hint">Admin accounts currently use the <strong>@letsplay.qa</strong> email domain.</div>
</div>
</body>
</html>

