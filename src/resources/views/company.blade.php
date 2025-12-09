<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>カンパニーページです</h2>
    <a href="/profile">プロフィール</a>
    <a href="{{ route('profile') }}">プロフィールルート</a>

    <a href="{{ route('user.show', ['id' => 1]) }}">ユーザー1</a>
    <a href="{{ route('user.show', ['id' => 100]) }}">ユーザー100</a>

    <a href="{{ route('admin.dashboard') }}">admin/dashbord</a>
    <a href="{{ route('admin.users') }}">admin/users</a>


</body>

</html>