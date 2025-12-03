<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar h2 {
            font-size: 24px;
        }

        .logout-form button {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .logout-form button:hover {
            background: white;
            color: #667eea;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .profile-card h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 30px;
            border: 4px solid #667eea;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            object-fit: cover;
        }

        .info-group {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            text-align: left;
        }

        .info-group strong {
            color: #667eea;
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-group p {
            color: #333;
            font-size: 16px;
            word-break: break-all;
        }

        .success-message {
            background: #efe;
            color: #3c3;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h2>My Dashboard</h2>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>

    <div class="container">
        <div class="profile-card">
            @if(session('status'))
                <div class="success-message">
                    {{ session('status') }}
                </div>
            @endif

            <h1>Welcome, {{ auth()->user()->name }}!</h1>
            
            @if(auth()->user()->avatar)
                <img src="{{ auth()->user()->avatar }}" alt="Avatar" class="avatar">
            @else
                <div class="avatar" style="background: #667eea; display: flex; align-items: center; justify-content: center; color: white; font-size: 48px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif

            <div class="info-group">
                <strong>Full Name</strong>
                <p>{{ auth()->user()->name }}</p>
            </div>

            <div class="info-group">
                <strong>Email Address</strong>
                <p>{{ auth()->user()->email }}</p>
            </div>

            @if(auth()->user()->google_id)
                <div class="info-group">
                    <strong>Login Method</strong>
                    <p>Google OAuth</p>
                </div>
            @else
                <div class="info-group">
                    <strong>Login Method</strong>
                    <p>Traditional Login</p>
                </div>
            @endif

            <div class="info-group">
                <strong>Member Since</strong>
                <p>{{ auth()->user()->created_at->format('F j, Y \a\t g:i A') }}</p>
            </div>
        </div>
    </div>
</body>
</html>
