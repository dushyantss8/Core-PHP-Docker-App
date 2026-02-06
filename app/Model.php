<?php

namespace App;

use Generator;
use PDOStatement;

abstract class Model
{
    protected DB $db;

    public function __construct()
    {
        $this->db = App::db();
    }

    /**
     * Fetch data rows from DB in lazy mode using Generator
     *
     * @param PDOStatement $stmt
     * @return Generator
     */
    public function fetchLazy(PDOStatement $stmt): Generator
    {
        foreach ($stmt as $row) {
            yield $row;
        }
    }
}