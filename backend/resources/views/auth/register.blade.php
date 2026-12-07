<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | ShopSphere</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .register-box {
            background: white;
            width: 350px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #172554;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #172554;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        a {
            color: #172554;
        }
    </style>
</head>

<body>

<div class="register-box">

    <h2>Create Account</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('customer.register.submit') }}" method="POST">
        @csrf

        <input type="text" name="name"
               placeholder="Full Name"
               value="{{ old('name') }}" required>

        <input type="email" name="email"
               placeholder="Email Address"
               value="{{ old('email') }}" required>

        <input type="password" name="password"
               placeholder="Password (minimum 8 characters)" required>

        <input type="password" name="password_confirmation"
               placeholder="Confirm Password" required>

        <button type="submit">Create Account</button>
    </form>

    <p style="text-align:center;">
        Already have an account?
        <a href="{{ route('customer.login') }}">Login</a>
    </p>

    <p style="text-align:center;">
        <a href="/">Back to ShopSphere</a>
    </p>

</div>

</body>
</html>
