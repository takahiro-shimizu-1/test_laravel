<!-- resources/views/greeting.blade.php -->

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>Greeting</title>
</head>

<body>
    <h1>こんにちは、{{ $name }}さん！</h1>
    @if ($age >= 20)
    <p>成人です</p>
    @elseif ($age >= 13)
    <p>未成年です</p>
    @else
    <p>子供です</p>
    @endif
</body>

</html>