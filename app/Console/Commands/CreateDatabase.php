<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class CreateDatabase extends Command
{
    protected $signature   = 'db:create';
    protected $description = 'Crée la base de données';

    public function handle()
    {
        $database  = config('database.connections.mysql.database');
        $charset   = config('database.connections.mysql.charset',    'utf8mb4');
        $collation = config('database.connections.mysql.collation',  'utf8mb4_unicode_ci');

        Config::set('database.connections.mysql.database', null);
        DB::reconnect('mysql');

        DB::statement("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET {$charset} COLLATE {$collation}");

        $this->info("✅ Base \"{$database}\" créée !");

        Config::set('database.connections.mysql.database', $database);
        DB::reconnect('mysql');

        return 0;
    }
}