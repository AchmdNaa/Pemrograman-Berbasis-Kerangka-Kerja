<?php

namespace App\Services\Graph;

use RuntimeException;

/** Dilempar saat Neo4j tidak bisa dihubungi; halaman Modul B menampilkan pesan "layanan rekomendasi tidak tersedia". */
class GraphUnavailableException extends RuntimeException
{
}
