<?php
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;

final class Sel
{
    public static function driver(): RemoteWebDriver
    {
        $host = getenv('SELENIUM_URL') ?: 'http://127.0.0.1:4444/wd/hub';
        $caps = DesiredCapabilities::chrome();
        return RemoteWebDriver::create($host, $caps);
    }

    public static function baseUrl(): string
    {
        return getenv('BASE_URL') ?: 'http://127.0.0.1:8000';
    }

    public static function uniqueUsername(string $prefix = 'u'): string
    {
        return $prefix . bin2hex(random_bytes(4));
    }
}

