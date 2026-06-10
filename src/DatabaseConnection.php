<?php

namespace OpenTutorials;

/**
 * Manages database connections and configuration.
 */
class DatabaseConnection
{
    private string $host;
    private string $user;
    private string $password;
    private string $database;

    /** @var resource|false|null */
    private $link = null;

    public function __construct(string $host, string $user, string $password, string $database)
    {
        $this->host = $host;
        $this->user = $user;
        $this->password = $password;
        $this->database = $database;
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function getUser(): string
    {
        return $this->user;
    }

    public function getDatabase(): string
    {
        return $this->database;
    }

    /**
     * Validate connection parameters before attempting to connect.
     *
     * @return string[] List of validation error messages (empty if valid).
     */
    public function validate(): array
    {
        $errors = [];

        if (empty($this->host)) {
            $errors[] = 'Host cannot be empty';
        }
        if (empty($this->user)) {
            $errors[] = 'User cannot be empty';
        }
        if (empty($this->database)) {
            $errors[] = 'Database name cannot be empty';
        }

        return $errors;
    }

    /**
     * Build a PDO DSN string from the connection parameters.
     */
    public function buildDsn(): string
    {
        return sprintf('mysql:host=%s;dbname=%s;charset=utf8', $this->host, $this->database);
    }
}
