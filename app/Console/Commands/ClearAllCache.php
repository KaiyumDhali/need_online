<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ClearAllCache extends Command
{
    protected $signature = 'cache:clear-all';
    protected $description = 'Clear all Laravel caches (config, route, view, app)';

    public function handle()
    {
        $this->info('Clearing application cache...');
        Artisan::call('cache:clear');
        $this->line(Artisan::output());

        $this->info('Clearing route cache...');
        Artisan::call('route:clear');
        $this->line(Artisan::output());

        $this->info('Clearing config cache...');
        Artisan::call('config:clear');
        $this->line(Artisan::output());

        $this->info('Clearing view cache...');
        Artisan::call('view:clear');
        $this->line(Artisan::output());

        $this->info('Clearing compiled classes...');
        Artisan::call('clear-compiled');
        $this->line(Artisan::output());

        $this->info('✅ All caches cleared successfully!');
    }
}
