<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;

class CreateTriporaDatabase extends Command
{
    protected $signature = 'tripora:create-database';

    protected $description = 'Create Tripora MySQL database automatically';

    public function handle()
    {
        $database = config('database.connections.mysql.database');

        $pdo = new PDO(
            'mysql:host=127.0.0.1;port=3306;charset=utf8mb4',
            config('database.connections.mysql.username'),
            config('database.connections.mysql.password')
        );

        $pdo->exec(
            "CREATE DATABASE IF NOT EXISTS `$database`
             CHARACTER SET utf8mb4
             COLLATE utf8mb4_unicode_ci"
        );

        $this->info("Database $database berhasil dibuat!");

        return self::SUCCESS;
    }
}
