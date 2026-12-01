<?php

function serveScheduleAssets(string $semesterDir, string $type): void
{
    $requested = $_GET['p'] ?? '';
    $names = is_string($requested) ? array_map('trim', explode(',', $requested)) : [];

    if ($type === 'css') {
        header('Content-Type: text/css; charset=UTF-8');
        header('Cache-Control: public, max-age=86400');
        $files = ['fonts/Roboto/Roboto.css', 'css/index.css'];
        if (in_array('perfectscrollbar', $names, true)) {
            $files[] = 'css/perfectscrollbar.css';
        }
        $separator = "\n";
    } else {
        header('Content-Type: text/javascript; charset=UTF-8');
        header('Cache-Control: public, max-age=2592000');
        $allowed = ['jquery-3.3.1', 'perfectscrollbar', 'date.format', 'schedule'];
        $files = array_map(static function (string $name): string {
            return 'js/' . $name . '.js';
        }, array_intersect($names, $allowed));
        $separator = ";\n";
    }

    foreach ($files as $file) {
        $path = $semesterDir . '/' . $file;
        if (is_file($path)) {
            readfile($path);
            echo $separator;
        }
    }
}
