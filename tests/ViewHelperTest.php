<?php

namespace OpenTutorials\Tests;

use OpenTutorials\ViewHelper;
use PHPUnit\Framework\TestCase;

class ViewHelperTest extends TestCase
{
    // --- escape tests ---

    public function testEscapePlainText(): void
    {
        $this->assertSame('hello', ViewHelper::escape('hello'));
    }

    public function testEscapeHtmlTags(): void
    {
        $this->assertSame('&lt;script&gt;alert(1)&lt;/script&gt;', ViewHelper::escape('<script>alert(1)</script>'));
    }

    public function testEscapeQuotes(): void
    {
        $escaped = ViewHelper::escape('"hello" & \'world\'');

        $this->assertStringContainsString('&quot;', $escaped);
        $this->assertStringContainsString('&apos;', $escaped);
        $this->assertStringContainsString('&amp;', $escaped);
    }

    public function testEscapeEmptyString(): void
    {
        $this->assertSame('', ViewHelper::escape(''));
    }

    public function testEscapeUnicodeCharacters(): void
    {
        $this->assertSame('변수와 상수', ViewHelper::escape('변수와 상수'));
    }

    // --- renderNavItem tests ---

    public function testRenderNavItemOutputsLink(): void
    {
        $topic = ['id' => 1, 'title' => 'JavaScript'];
        $html = ViewHelper::renderNavItem($topic);

        $this->assertStringContainsString('<li>', $html);
        $this->assertStringContainsString('</li>', $html);
        $this->assertStringContainsString('href="?id=1"', $html);
        $this->assertStringContainsString('JavaScript', $html);
    }

    public function testRenderNavItemEscapesTitle(): void
    {
        $topic = ['id' => 1, 'title' => '<script>xss</script>'];
        $html = ViewHelper::renderNavItem($topic);

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function testRenderNavItemEscapesId(): void
    {
        $topic = ['id' => '"><script>', 'title' => 'Test'];
        $html = ViewHelper::renderNavItem($topic);

        $this->assertStringNotContainsString('"><script>', $html);
    }

    public function testRenderNavItemWithKoreanTitle(): void
    {
        $topic = ['id' => 2, 'title' => '변수와 상수'];
        $html = ViewHelper::renderNavItem($topic);

        $this->assertStringContainsString('변수와 상수', $html);
        $this->assertStringContainsString('href="?id=2"', $html);
    }

    // --- renderNavList tests ---

    public function testRenderNavListWithMultipleTopics(): void
    {
        $topics = [
            ['id' => 1, 'title' => 'JavaScript'],
            ['id' => 2, 'title' => 'Variables'],
        ];
        $html = ViewHelper::renderNavList($topics);

        $this->assertStringStartsWith('<ul>', $html);
        $this->assertStringEndsWith('</ul>', $html);
        $this->assertSame(2, substr_count($html, '<li>'));
    }

    public function testRenderNavListWithEmptyArray(): void
    {
        $html = ViewHelper::renderNavList([]);

        $this->assertSame('<ul></ul>', $html);
    }

    public function testRenderNavListWithSingleTopic(): void
    {
        $topics = [['id' => 1, 'title' => 'Solo']];
        $html = ViewHelper::renderNavList($topics);

        $this->assertSame(1, substr_count($html, '<li>'));
    }

    // --- renderArticle tests ---

    public function testRenderArticleWithValidTopic(): void
    {
        $topic = ['title' => 'Functions', 'description' => '<p>About functions</p>'];
        $html = ViewHelper::renderArticle($topic);

        $this->assertStringContainsString('<article>', $html);
        $this->assertStringContainsString('<h2>Functions</h2>', $html);
        $this->assertStringContainsString('<p>About functions</p>', $html);
    }

    public function testRenderArticleReturnsEmptyForNull(): void
    {
        $this->assertSame('', ViewHelper::renderArticle(null));
    }

    public function testRenderArticleEscapesTitle(): void
    {
        $topic = ['title' => '<img onerror=alert(1)>', 'description' => 'safe'];
        $html = ViewHelper::renderArticle($topic);

        $this->assertStringNotContainsString('<img onerror', $html);
        $this->assertStringContainsString('&lt;img onerror', $html);
    }

    public function testRenderArticlePreservesDescriptionHtml(): void
    {
        $topic = ['title' => 'Test', 'description' => '<ul><li>item</li></ul>'];
        $html = ViewHelper::renderArticle($topic);

        $this->assertStringContainsString('<ul><li>item</li></ul>', $html);
    }

    // --- resolveBodyClass tests ---

    public function testResolveBodyClassWithBlack(): void
    {
        $this->assertSame('black', ViewHelper::resolveBodyClass('black'));
    }

    public function testResolveBodyClassWithWhite(): void
    {
        $this->assertSame('white', ViewHelper::resolveBodyClass('white'));
    }

    public function testResolveBodyClassWithNull(): void
    {
        $this->assertSame('', ViewHelper::resolveBodyClass(null));
    }

    public function testResolveBodyClassRejectsInvalidTheme(): void
    {
        $this->assertSame('', ViewHelper::resolveBodyClass('red'));
    }

    public function testResolveBodyClassRejectsXssAttempt(): void
    {
        $this->assertSame('', ViewHelper::resolveBodyClass('"><script>'));
    }
}
