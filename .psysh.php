<?php
// PsySH helper: `full($v)` でコレクション／モデルを省略なしに表示します。
// ここをプロジェクトルートに置くことで、どのディレクトリからでも
// `php artisan tinker` 起動時に自動で読み込まれます。

if (!function_exists('full')) {
    function full($v)
    {
        if ($v instanceof \Illuminate\Support\Collection) {
            echo json_encode($v->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
            return;
        }

        if (is_object($v) && method_exists($v, 'toArray')) {
            echo json_encode($v->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
            return;
        }

        if (is_array($v)) {
            echo json_encode($v, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
            return;
        }

        print_r($v);
        echo PHP_EOL;
    }
}

if (!function_exists('f')) {
    function f($v)
    {
        full($v);
    }
}

// af(): assign-and-full の略。代入時にフル表示したいときに
// `$products = af(App\Models\Product::all());` のように使います。
if (!function_exists('af')) {
    function af($v)
    {
        full($v);
        return $v;
    }
}
