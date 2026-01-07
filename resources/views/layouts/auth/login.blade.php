<?php
session_start();
if(isset($_SESSION['username'])){
    header("Location: LoginController.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Dulu</title>
    <style>
        body {
            font-family: Arial;
            background: #f3f3f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: white;
            padding: 25px;
            width: 300px;
            border-radius: 12px;
            box-shadow: 0 0 10px #ddd;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border-radius: 8px;
            border: 1px solid #aaa;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 12px;
            border-radius: 8px;
            border: none;
            background: #4a90e2;
            color: white;
            cursor: pointer;
        }
        button:hover{
            background: #357ABD;
        }
    </style>
</head>
<body>
<div class="box">
    <h3>Login</h3>
    <form action="/login" method="POST">
        @csrf
        <input type="text" name="username" placeholder="Username..." required>
        <input type="password" name="password" placeholder="Password..." required>
        <button type="submit">Masuk</button>
    </form>
</div>
</body>
</html>