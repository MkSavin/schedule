<?php

class Encoding
{
    public static function ToUTF8(string $value): string
    {
        return mb_check_encoding($value, 'UTF-8')
            ? $value
            : mb_convert_encoding($value, 'UTF-8', 'Windows-1251');
    }
}

function escapeHtml($value): string
{
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function scheduleThemeClass($theme): string
{
    return in_array($theme, ['normal', 'dark', 'black'], true) ? $theme . 'theme' : 'normaltheme';
}
