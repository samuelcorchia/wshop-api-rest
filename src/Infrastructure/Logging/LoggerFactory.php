<?php

namespace App\Infrastructure\Logging;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Psr\Log\LoggerInterface;

class LoggerFactory {
    private static ?LoggerInterface $logger = null;

    public static function create(): LoggerInterface {
        if (self::$logger === null) {
            self::$logger = new Logger('inventory');
            self::$logger->pushHandler(new StreamHandler(__DIR__ . '/../../../var/logs/app.log', Logger::DEBUG));
        }

        return self::$logger;
    }
}