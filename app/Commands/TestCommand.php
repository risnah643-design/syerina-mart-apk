<?php

namespace App\Commands;

use LaravelZero\Framework\Commands\Command;

class TestCommand extends Command
{
    protected $signature = 'test';
    protected $description = 'Test command to verify environment';

    public function handle()
    {
        $this->info("Environment Verified! We are in the same directory.");
        $this->info("Current Directory: " . getcwd());
    }
}
