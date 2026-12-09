<?php
namespace App\RelationsResolver;
abstract class BaseRelationsResolver
{
    protected static array $topLevel = [];
    protected static array $nested = [];
    protected static array $presets = [];

    public static function resolve(array $keys): array
    {
        $expanded = static::expandPresets($keys);
        $with = [];

        foreach ($expanded as $key) {
            if (str_contains($key, '.')) {
                [$parent, $child] = explode('.', $key, 2);
                if (!isset(static::$topLevel[$parent])) continue;

                $parentRelation = static::$topLevel[$parent];
                $childRelation = static::$nested[$parent][$child] ?? null;

                if ($childRelation) {
                    $with[] = "{$parentRelation}.{$childRelation}";
                }
            } elseif (isset(static::$topLevel[$key])) {
                $with[] = static::$topLevel[$key];
            }
        }

        return array_values(array_unique($with));
    }

    protected static function expandPresets(array $keys): array
    {
        $result = [];
        foreach ($keys as $key) {
            if (isset(static::$presets[$key])) {
                $result = array_merge($result, static::expandPresets(static::$presets[$key]));
            } else {
                $result[] = $key;
            }
        }
        return array_unique($result);
    }
}