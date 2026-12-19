<?php

return [
    'disk' => env('DB_BACKUP_DISK', 'local'),
    'path' => env('DB_BACKUP_PATH', 'backups'),
    'retention_days' => (int) env('DB_BACKUP_RETENTION_DAYS', 14),
    'mysql_dump_binary' => env('DB_DUMP_BINARY', 'mysqldump'),
];
