<?php

namespace App\Support;

/**
 * Outline icon set exported from the Figma design system (24x24 grid).
 *
 * Each line in resources/icons/*.txt has the shape:  name|pathData|pathData|...
 * Each icon is emitted once as a <symbol> in an inline sprite (see partials/icon-sprite)
 * and referenced with <use>, filled with currentColor so it inherits the text colour.
 */
class Icons
{
    /** @var array<string, array<int, string>>|null */
    private static ?array $icons = null;

    /** @var array<string, true> Icons referenced during the current render (emitted once as an SVG sprite). */
    private static array $used = [];

    /**
     * Mark an icon as used and return the id of its sprite symbol.
     */
    public static function use(string $name): string
    {
        self::$used[$name] = true;

        return 'icon-'.$name;
    }

    /**
     * Return the icons referenced so far and reset the registry for the next render.
     *
     * @return array<string, array<int, string>>
     */
    public static function flush(): array
    {
        $icons = array_intersect_key(self::all(), self::$used);
        self::$used = [];

        return $icons;
    }

    /**
     * @return array<int, string>
     */
    public static function paths(string $name): array
    {
        return self::all()[$name] ?? [];
    }

    public static function has(string $name): bool
    {
        return isset(self::all()[$name]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public static function all(): array
    {
        if (self::$icons !== null) {
            return self::$icons;
        }

        $icons = [];

        foreach (glob(resource_path('icons/*.txt')) ?: [] as $file) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                $parts = explode('|', trim($line));
                $icons[array_shift($parts)] = $parts;
            }
        }

        return self::$icons = $icons;
    }
}
