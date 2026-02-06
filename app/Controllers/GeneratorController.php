<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Attributes\Get;
use App\Attributes\Post;
use App\Attributes\Put;
use Generator;

class GeneratorController
{
    #[Get('/examples/generator')]
    public function index(): void
    {
//        $nums = range(1, 3_000_000);

        $nums = $this->lazyRange(1, 300);

        foreach ($nums as $key => $val) {
            echo "$key : $val <br />";
        }
    }

    #[Post('/example/generator')]
    public function store(): void
    {
        echo "Store method called";
    }

    #[Put('/example/generator')]
    public function update(): void
    {
        echo "Update method called";
    }

    /**
     * @param int $start
     * @param int $end
     * @return Generator
     */
    private function lazyRange(int $start, int $end): Generator
    {
        for ($i = $start; $i <= $end; $i++) {
//            yield $i;
            yield $i * 5 => $i;
        }
    }
}