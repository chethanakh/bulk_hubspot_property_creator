<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestCode extends Command
{
    protected $signature = 'app:tc';

    protected $description = 'This is a test command.';

    public function handle()
    {
        $this->info('Running test command...');
    }
}
