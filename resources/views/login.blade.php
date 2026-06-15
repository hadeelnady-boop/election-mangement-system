<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #4facfe;
            border: none;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #00c6ff;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>Admin Login</h2>
    @if($errors->any())
    {{$errors->first()}}
    @endif
    <form method="POST" action="/admin">
        @csrf

        <input type="name" name="name" placeholder="Enter name" required>
        <input type="password" name="password" placeholder="Enter your code" required>
        <input type="N_id" name="N_id" placeholder="Enter nation_id" required>
        

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>