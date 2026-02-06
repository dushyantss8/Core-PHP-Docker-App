<?php

declare(strict_types=1);

namespace App;

class Connection
{
    protected string $link;
    private string $dsn;
    private string $username;
    private string $password;

    public function __construct(
        string $dsn,
        string $username,
        string $password
    ) {
        $this->dsn = $dsn;
        $this->username = $username;
        $this->password = $password;
        $this->connect();
    }

    private function connect(): void
    {
        $this->link = "$this->dsn;$this->username;$this->password";
        var_dump($this->link);
    }

    public function __sleep(): array
    {
        return [
            "dsn",
            "username",
            "password"
        ];
    }

    public function __wakeup(): void
    {
        $this->connect();
    }
}