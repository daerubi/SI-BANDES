<?php

namespace App\Core;

class Config
{
    protected static $configs = [];

    public static function load($file)
    {
        $path = __DIR__ . '/../../config/' . $file . '.php';
        if (file_exists($path)) {
            static::$configs[$file] = require $path;
            return true;
        }
        return false;
    }

    public static function get($key, $default = null)
    {
        $parts = explode('.', $key);
        $file = array_shift($parts);

        if (!isset(static::$configs[$file])) {
            if (!static::load($file)) {
                return $default;
            }
        }

        $value = static::$configs[$file];
        foreach ($parts as $part) {
            if (isset($value[$part])) {
                $value = $value[$part];
            } else {
                return $default;
            }
        }

        return $value;
    }
}
