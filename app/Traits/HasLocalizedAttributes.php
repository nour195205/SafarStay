<?php

namespace App\Traits;

trait HasLocalizedAttributes
{
    public function localized(string $field, ?string $locale = null): mixed
    {
        $locale = $locale ?: app()->getLocale();
        $primary = "{$field}_{$locale}";
        $fallback = "{$field}_en";

        $value = $this->{$primary} ?? null;
        if ($value === null || $value === '') {
            $value = $this->{$fallback} ?? null;
        }

        return $value;
    }
}
