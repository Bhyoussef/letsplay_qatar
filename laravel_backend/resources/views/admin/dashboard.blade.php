<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Let's Play Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; margin: 0; }
        .wrap { max-width: 1000px; margin: 30px auto; padding: 0 16px; }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; }
        .card { background: #fff; border-radius: 10px; padding: 16px; box-shadow: 0 6px 20px rgba(0,0,0,.06); }
        .k { color: #6b7280; font-size: 13px; }
        .v { font-size: 28px; font-weight: bold; margin-top: 6px; }
        button { padding: 10px 14px; border: 0; border-radius: 8px; background: #ef4444; color: #fff; cursor: pointer; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <h1>Let's Play Admin Dashboard</h1>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <div class="grid">
        <div class="card"><div class="k">Users</div><div class="v">{{ $stats['users'] }}</div></div>
        <div class="card"><div class="k">Playgrounds</div><div class="v">{{ $stats['playgrounds'] }}</div></div>
        <div class="card"><div class="k">Categories</div><div class="v">{{ $stats['categories'] }}</div></div>
        <div class="card"><div class="k">Matches</div><div class="v">{{ $stats['matches'] }}</div></div>
        <div class="card"><div class="k">Bookings</div><div class="v">{{ $stats['bookings'] }}</div></div>
    </div>
</div>
</body>
</html>

