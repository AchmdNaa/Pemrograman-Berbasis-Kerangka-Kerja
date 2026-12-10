<?php

namespace App\Services\Graph;

use RuntimeException;

/** Kueri Cypher ditolak Neo4j (salah sintaks, prosedur GDS tidak ada, dll.). */
class GraphQueryException extends RuntimeException
{
    public function __construct(string $message, public readonly string $cypher = '')
    {
        parent::__construct($message);
    }
}
