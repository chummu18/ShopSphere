<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account | ShopSphere</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #222;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1, h2 {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere</h2>
    <a href="/">Back to Home</a>
</header>

<div class="container">

    <h1>My Account</h1>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <h2>Personal Information</h2>

        <form action="{{ route('customer.profile.update') }}" method="POST">
            @csrf

            <label>Name</label>
            <input type="text" name="name"
                value="{{ old('name', $user->name) }}">

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Email Address</label>
            <input type="email" name="email"
                value="{{ old('email', $user->email) }}">

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">Update Profile</button>
        </form>

    </div>

    <div class="card">

        <h2>Change Password</h2>

        <form action="{{ route('customer.password.update') }}" method="POST">
            @csrf

            <label>Current Password</label>
            <input type="password" name="current_password">

            @error('current_password')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>New Password</label>
            <input type="password" name="password">

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation">

            <button type="submit">Change Password</button>
        </form>

    </div>

</div>

</body>
</html>
