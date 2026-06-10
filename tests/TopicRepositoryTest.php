<?php

namespace OpenTutorials\Tests;

use OpenTutorials\TopicRepository;
use PHPUnit\Framework\TestCase;

class TopicRepositoryTest extends TestCase
{
    private \PDO $pdo;
    private TopicRepository $repo;

    protected function setUp(): void
    {
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec(
            'CREATE TABLE topic (
                id INTEGER PRIMARY KEY,
                title TEXT NOT NULL,
                description TEXT NOT NULL
            )'
        );
        $this->pdo->exec("INSERT INTO topic (id, title, description) VALUES (1, 'JavaScript', 'Intro to JS')");
        $this->pdo->exec("INSERT INTO topic (id, title, description) VALUES (2, 'Variables', 'About variables')");
        $this->pdo->exec("INSERT INTO topic (id, title, description) VALUES (3, 'Functions', 'About functions')");

        $this->repo = new TopicRepository($this->pdo);
    }

    // --- sanitizeId tests ---

    public function testSanitizeIdWithValidInteger(): void
    {
        $this->assertSame(5, TopicRepository::sanitizeId(5));
    }

    public function testSanitizeIdWithValidNumericString(): void
    {
        $this->assertSame(42, TopicRepository::sanitizeId('42'));
    }

    public function testSanitizeIdReturnsNullForNull(): void
    {
        $this->assertNull(TopicRepository::sanitizeId(null));
    }

    public function testSanitizeIdReturnsNullForEmptyString(): void
    {
        $this->assertNull(TopicRepository::sanitizeId(''));
    }

    public function testSanitizeIdReturnsNullForZero(): void
    {
        $this->assertNull(TopicRepository::sanitizeId(0));
    }

    public function testSanitizeIdReturnsNullForNegative(): void
    {
        $this->assertNull(TopicRepository::sanitizeId(-1));
    }

    public function testSanitizeIdReturnsNullForNonNumericString(): void
    {
        $this->assertNull(TopicRepository::sanitizeId('abc'));
    }

    public function testSanitizeIdRejectsFloatString(): void
    {
        $this->assertNull(TopicRepository::sanitizeId('3.14'));
    }

    public function testSanitizeIdRejectsSqlInjection(): void
    {
        $this->assertNull(TopicRepository::sanitizeId('1 OR 1=1'));
    }

    // --- query builder tests ---

    public function testBuildTopicQueryContainsParameterizedPlaceholder(): void
    {
        $query = TopicRepository::buildTopicQuery();

        $this->assertStringContainsString(':id', $query);
        $this->assertStringContainsString('SELECT', $query);
        $this->assertStringContainsString('FROM topic', $query);
    }

    public function testBuildListQuerySelectsIdAndTitle(): void
    {
        $query = TopicRepository::buildListQuery();

        $this->assertStringContainsString('SELECT id, title FROM topic', $query);
    }

    // --- findById tests ---

    public function testFindByIdReturnsTopicWhenExists(): void
    {
        $topic = $this->repo->findById(1);

        $this->assertNotNull($topic);
        $this->assertSame('JavaScript', $topic['title']);
        $this->assertSame('Intro to JS', $topic['description']);
    }

    public function testFindByIdReturnsNullWhenNotExists(): void
    {
        $this->assertNull($this->repo->findById(999));
    }

    public function testFindByIdReturnsDifferentTopics(): void
    {
        $topic = $this->repo->findById(2);

        $this->assertNotNull($topic);
        $this->assertSame('Variables', $topic['title']);
    }

    // --- findAll tests ---

    public function testFindAllReturnsAllTopics(): void
    {
        $topics = $this->repo->findAll();

        $this->assertCount(3, $topics);
    }

    public function testFindAllReturnsIdAndTitle(): void
    {
        $topics = $this->repo->findAll();

        $this->assertArrayHasKey('id', $topics[0]);
        $this->assertArrayHasKey('title', $topics[0]);
    }

    public function testFindAllReturnsEmptyForEmptyTable(): void
    {
        $this->pdo->exec('DELETE FROM topic');
        $topics = $this->repo->findAll();

        $this->assertSame([], $topics);
    }

    public function testFindAllPreservesOrder(): void
    {
        $topics = $this->repo->findAll();
        $titles = array_column($topics, 'title');

        $this->assertSame(['JavaScript', 'Variables', 'Functions'], $titles);
    }
}
