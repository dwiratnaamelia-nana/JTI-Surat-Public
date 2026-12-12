<?php

use Illuminate\Support\Str;

if (!function_exists('isKeyValue')) {
    function isKeyValue(mixed $value): bool
    {
        $emptyArray = is_array($value) && !count($value);

        return $emptyArray || (is_array($value) && !array_is_list($value));
    }
}

if (!function_exists('getValue')) {
    function getValue(mixed $value): mixed
    {
        if (($result = decodeJson($value))['valid']) {
            return $result['decoded'];
        }

        if (isKeyValue($value)) {
            return (object) $value;
        }

        return $value;
    }
}

if (!function_exists('decodeJson')) {
    function decodeJson(mixed $value): array
    {
        if (is_array($value) || blank($value)) {
            return [
                'valid' => false,
            ];
        }

        $decoded = json_decode($value);

        return [
            'valid' => json_last_error() == JSON_ERROR_NONE,
            'decoded' => $decoded,
        ];
    }
}

if (!function_exists('uuid')) {
    function uuid(): string
    {
        return Str::uuid()->toString();
    }
}

if (!function_exists('merge')) {
    function merge(array ...$arrays): array
    {
        $result = array_shift($arrays);

        foreach ($arrays as $array) {
            foreach ($array as $key => $value) {
                if (is_array($value) && isset($result[$key]) && is_array($result[$key])) {
                    $result[$key] = merge($result[$key], $value);
                } else {
                    $result[$key] = $value;
                }
            }
        }

        return $result;
    }
}

if (!function_exists('success')) {
    function success(int $status, mixed $data = null)
    {
        return response()->json([
            'status' => $status,
            'message' => __("response.$status"),
            'data' => $data,
        ], $status);
    }
}

if (!function_exists('ok')) {
    function ok($data = null)
    {
        return success(200, $data);
    }
}

if (!function_exists('created')) {
    function created($data = null)
    {
        return success(201, $data);
    }
}

if (!function_exists('no_content')) {
    function no_content($data = null)
    {
        // return success(204, $data);
        return success(204);
    }
}
