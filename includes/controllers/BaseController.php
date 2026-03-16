<?php
declare(strict_types=1);

namespace App\Controllers;

use PDO;

abstract class BaseController
{
    public function __construct(
        protected PDO $pdo,
        protected array $config
    ) {}
}

