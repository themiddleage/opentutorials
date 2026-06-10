<?php

namespace OpenTutorials\Tests;

use OpenTutorials\DatabaseConnection;
use PHPUnit\Framework\TestCase;

class DatabaseConnectionTest extends TestCase
{
    public function testConstructorSetsProperties(): void
    {
        $conn = new DatabaseConnection('localhost', 'root', 'pass', 'testdb');

        $this->assertSame('localhost', $conn->getHost());
        $this->assertSame('root', $conn->getUser());
        $this->assertSame('testdb', $conn->getDatabase());
    }

    public function testValidatePassesWithValidParams(): void
    {
        $conn = new DatabaseConnection('localhost', 'root', 'pass', 'mydb');

        $this->assertSame([], $conn->validate());
    }

    public function testValidateFailsWithEmptyHost(): void
    {
        $conn = new DatabaseConnection('', 'root', 'pass', 'mydb');
        $errors = $conn->validate();

        $this->assertContains('Host cannot be empty', $errors);
    }

    public function testValidateFailsWithEmptyUser(): void
    {
        $conn = new DatabaseConnection('localhost', '', 'pass', 'mydb');
        $errors = $conn->validate();

        $this->assertContains('User cannot be empty', $errors);
    }

    public function testValidateFailsWithEmptyDatabase(): void
    {
        $conn = new DatabaseConnection('localhost', 'root', 'pass', '');
        $errors = $conn->validate();

        $this->assertContains('Database name cannot be empty', $errors);
    }

    public function testValidateCollectsMultipleErrors(): void
    {
        $conn = new DatabaseConnection('', '', 'pass', '');
        $errors = $conn->validate();

        $this->assertCount(3, $errors);
    }

    public function testValidateAllowsEmptyPassword(): void
    {
        $conn = new DatabaseConnection('localhost', 'root', '', 'mydb');
        $errors = $conn->validate();

        $this->assertSame([], $errors);
    }

    public function testBuildDsn(): void
    {
        $conn = new DatabaseConnection('127.0.0.1', 'user', 'pass', 'opentutorials');

        $this->assertSame(
            'mysql:host=127.0.0.1;dbname=opentutorials;charset=utf8',
            $conn->buildDsn()
        );
    }

    public function testBuildDsnWithDifferentParams(): void
    {
        $conn = new DatabaseConnection('db.example.com', 'admin', 'secret', 'production');

        $this->assertSame(
            'mysql:host=db.example.com;dbname=production;charset=utf8',
            $conn->buildDsn()
        );
    }
}
