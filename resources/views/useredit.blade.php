<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Document</title>
</head>

<body>
    @include('navbar');
    <form method="POST" action="/edituser/{{ $user->id }}">
        @csrf
        @method('PUT')
        <input name="editname" type="text" value="{{ $user->name }}">Name</input>
        <input name="editemail" type="email" value="{{ $user->email }}">Email</input>
        <input name="editrole" type="text" value="{{ $user->role }}">Role </input>
        <button>Confirm</button>
    </form>
</body>

</html>
