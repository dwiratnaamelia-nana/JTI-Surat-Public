<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class SafeHtmlContent implements CastsAttributes
{
    public function set($model, string $key, $value, array $attributes)
    {
        return $this->clean($value);
    }

    public function get($model, string $key, $value, array $attributes)
    {
        if (!$value) {
            return $value;
        }

        return html_entity_decode($this->clean($value));
    }

    private function clean($value)
    {
        return str_replace(
            ['&', '<', '"'],
            ['&amp;', '&lt;', '&quot;'],
            $value
        );
    }
}
