<?php

namespace OpenTutorials;

/**
 * Helper for rendering HTML views.
 */
class ViewHelper
{
    /**
     * Escape a string for safe HTML output.
     */
    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Render a single navigation list item.
     *
     * @param array{id: int|string, title: string} $topic
     */
    public static function renderNavItem(array $topic): string
    {
        $id = self::escape((string) $topic['id']);
        $title = self::escape($topic['title']);

        return sprintf('<li><a href="?id=%s">%s</a></li>', $id, $title);
    }

    /**
     * Render the full navigation list from an array of topics.
     *
     * @param array<int, array{id: int|string, title: string}> $topics
     */
    public static function renderNavList(array $topics): string
    {
        if (empty($topics)) {
            return '<ul></ul>';
        }

        $items = array_map([self::class, 'renderNavItem'], $topics);

        return '<ul>' . implode('', $items) . '</ul>';
    }

    /**
     * Render the article section for a given topic.
     *
     * @param array{title: string, description: string}|null $topic
     */
    public static function renderArticle(?array $topic): string
    {
        if ($topic === null) {
            return '';
        }

        $title = self::escape($topic['title']);
        $description = $topic['description']; // Already HTML content

        return sprintf(
            '<article><h2>%s</h2><div class="description">%s</div></article>',
            $title,
            $description
        );
    }

    /**
     * Determine the CSS class for the body element based on a theme parameter.
     *
     * @param string|null $theme The requested theme ('black' or 'white').
     * @return string The CSS class name, or empty string for default.
     */
    public static function resolveBodyClass(?string $theme): string
    {
        $allowed = ['black', 'white'];

        if ($theme !== null && in_array($theme, $allowed, true)) {
            return $theme;
        }

        return '';
    }
}
