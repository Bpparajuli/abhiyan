<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    public const DRAFT_PREFIX = '__draft.';

    protected $table = 'site_contents';

    protected $fillable = ['key', 'value'];

    protected static ?array $cache = null;

    protected static bool $previewMode = false;

    public static function flush(): void
    {
        static::$cache = null;
    }

    public static function enablePreview(bool $enabled = true): void
    {
        static::$previewMode = $enabled;
    }

    public static function isPreview(): bool
    {
        return static::$previewMode;
    }

    protected static function allValues(): array
    {
        if (static::$cache === null) {
            try {
                static::$cache = static::query()->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                static::$cache = [];
            }
        }

        return static::$cache;
    }

    /**
     * Resolve a content value. In admin preview mode, unpublished draft overrides
     * stored under `__draft.<key>` take precedence over live published values.
     */
    public static function getValue(string $key, $default = null)
    {
        $values = static::allValues();

        if (static::$previewMode) {
            $draftKey = self::DRAFT_PREFIX . $key;
            if (array_key_exists($draftKey, $values) && $values[$draftKey] !== null) {
                return $values[$draftKey];
            }
        }

        if (array_key_exists($key, $values) && $values[$key] !== null) {
            return $values[$key];
        }

        $schemaDefault = static::schemaDefault($key);
        if ($schemaDefault !== null) {
            return $schemaDefault;
        }

        return $default;
    }

    public static function getPublishedValue(string $key, $default = null)
    {
        $wasPreview = static::$previewMode;
        static::$previewMode = false;
        try {
            return static::getValue($key, $default);
        } finally {
            static::$previewMode = $wasPreview;
        }
    }

    public static function getDraftOrPublishedValue(string $key, $default = null)
    {
        $values = static::allValues();
        $draftKey = self::DRAFT_PREFIX . $key;

        if (array_key_exists($draftKey, $values) && $values[$draftKey] !== null) {
            return $values[$draftKey];
        }

        return static::getPublishedValue($key, $default);
    }

    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::flush();
    }

    public static function setDraft(string $key, $value): void
    {
        static::updateOrCreate(['key' => self::DRAFT_PREFIX . $key], ['value' => $value]);
        static::flush();
    }

    /**
     * Check whether any field in the given group has unpublished draft changes.
     */
    public static function hasDraftChanges(string $groupKey): bool
    {
        $values = static::allValues();
        foreach (static::fieldsForGroup($groupKey) as $field) {
            if (array_key_exists(self::DRAFT_PREFIX . $field['key'], $values)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Publish all drafts for a group into live keys and return list of changed keys.
     *
     * @return array<int, string>
     */
    public static function publishDrafts(string $groupKey): array
    {
        $changed = [];
        $values = static::allValues();

        foreach (static::fieldsForGroup($groupKey) as $field) {
            $key = $field['key'];
            $draftKey = self::DRAFT_PREFIX . $key;
            if (array_key_exists($draftKey, $values)) {
                static::updateOrCreate(['key' => $key], ['value' => $values[$draftKey]]);
                static::where('key', $draftKey)->delete();
                $changed[] = $key;
            }
        }

        static::flush();

        return $changed;
    }

    public static function discardDrafts(string $groupKey): void
    {
        $keys = array_map(
            fn (array $field) => self::DRAFT_PREFIX . $field['key'],
            static::fieldsForGroup($groupKey)
        );

        if (!empty($keys)) {
            static::whereIn('key', $keys)->delete();
            static::flush();
        }
    }

    /**
     * Return all fields for a group (supports both flat `fields` and grouped `sections`).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function fieldsForGroup(string $groupKey): array
    {
        $group = config('content.groups.' . $groupKey, []);
        $fields = (array) ($group['fields'] ?? []);

        foreach ((array) ($group['sections'] ?? []) as $section) {
            foreach ((array) ($section['fields'] ?? []) as $field) {
                $fields[] = $field;
            }
        }

        return $fields;
    }

    public static function labelFor(string $key): string
    {
        foreach ((array) config('content.groups', []) as $groupKey => $group) {
            foreach (static::fieldsForGroup($groupKey) as $field) {
                if (($field['key'] ?? null) === $key) {
                    return $field['label'] ?? $key;
                }
            }
        }

        return $key;
    }

    protected static function schemaDefault(string $key)
    {
        foreach ((array) config('content.groups', []) as $groupKey => $group) {
            foreach (static::fieldsForGroup($groupKey) as $field) {
                if (($field['key'] ?? null) === $key) {
                    return $field['default'] ?? null;
                }
            }
        }

        return null;
    }
}
