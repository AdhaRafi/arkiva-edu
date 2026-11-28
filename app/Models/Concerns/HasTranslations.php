<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    public function t(string $field): string
    {
        $locale = app()->getLocale();
        $translations = $this->translations ?? null;

        if (is_array($translations) && isset($translations[$locale][$field]) && filled($translations[$locale][$field])) {
            return (string) $translations[$locale][$field];
        }

        return (string) ($this->{$field} ?? '');
    }
}
