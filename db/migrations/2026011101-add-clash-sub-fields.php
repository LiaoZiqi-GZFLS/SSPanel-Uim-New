<?php

declare(strict_types=1);

use App\Interfaces\MigrationInterface;
use App\Services\DB;

return new class() implements MigrationInterface {
    public function up(): int
    {
        DB::getPdo()->exec(
            "ALTER TABLE `user` 
            ADD COLUMN `campus_sub_url` text NULL DEFAULT NULL COMMENT '校园网Clash订阅链接' AFTER `locale`,
            ADD COLUMN `normal_sub_url` text NULL DEFAULT NULL COMMENT '外网机场Clash订阅链接' AFTER `campus_sub_url`"
        );

        return 2026011101;
    }

    public function down(): int
    {
        DB::getPdo()->exec(
            "ALTER TABLE `user` 
            DROP COLUMN `campus_sub_url`,
            DROP COLUMN `normal_sub_url`"
        );

        return 2026011100;
    }
};