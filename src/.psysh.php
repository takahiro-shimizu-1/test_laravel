<?php
// PsySH helper: `full($v)` でコレクション／モデルを省略なしに表示します。
// プロジェクトのルート（artisan があるディレクトリ）に置くと
// `php artisan tinker` 起動時に自動で読み込まれます。

if (!function_exists('full')) {
    function full($v)
    {
        // コレクションや toArray を持つオブジェクトは配列化して整形JSONで出力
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

        // それ以外は print_r
        print_r($v);
        echo PHP_EOL;
    }
}

// short alias
if (!function_exists('f')) {
    function f($v)
    {
        full($v);
    }
}
