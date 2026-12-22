<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Console\Output\StreamOutput;

class TestCommand extends Command
{
    protected $signature = 'app:test';

    protected $description = 'Testing';

    public function handle(): int
    {
        Artisan::call('optimize:clear');

        $stream = fopen('php://output', 'w');

        Artisan::call('app:migrate');
        $exitCode = Artisan::call('test', [], new StreamOutput($stream));

        return $exitCode;
    }
}
