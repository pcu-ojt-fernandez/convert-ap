<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div style="border: 10px solid black">
        <form action="/registeruser" method="POST">
            @csrf
            <input type="text" name="registername">Name</input>
            <input type="email" name="registeremail">Email</input>
            <input type="password" name="registerpassword">Password</input>
            <button>Register</button>
        </form>
    </div>
    <div style="border: 10px solid black">
        <form action="/loginuser" method="POST">
            @csrf
            <input type="text" name="loginname">Name</input>
            <input type="email" name="loginemail">Email</input>
            <input type="password" name="loginpassword">Password</input>
            <button>Login</button>
        </form>
    </div>
</body>
</html>