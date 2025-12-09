<!-- resources/views/greeting.blade.php -->

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>Greeting</title>
</head>

<body>
    <!-- resources/views/users.blade.php -->

    <ul>
        @forelse ($users as $user)
        <li>{{ $user }}</li>
        @empty
        <p>ユーザーがいません</p>
        @endforelse
    </ul>
</body>

</html>