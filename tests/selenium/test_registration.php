<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;

$driver = Sel::driver();
$base = Sel::baseUrl();

$username = Sel::uniqueUsername('reg');
$pass = 'secret123';

try {
    // Open register
    $driver->get($base . '/register');
    $driver->findElement(WebDriverBy::name('username'))->sendKeys($username);
    $driver->findElement(WebDriverBy::name('password'))->sendKeys($pass);
    $driver->findElement(WebDriverBy::name('password2'))->sendKeys($pass);
    $driver->findElement(WebDriverBy::cssSelector('button[type=submit]'))->click();

    // Success redirect to home (or flash)
    $driver->wait(5)->until(WebDriverExpectedCondition::urlContains('/'));

    // Logout
    $driver->get($base . '/logout');

    // Login
    $driver->get($base . '/login');
    $driver->findElement(WebDriverBy::name('username'))->sendKeys($username);
    $driver->findElement(WebDriverBy::name('password'))->sendKeys($pass);
    $driver->findElement(WebDriverBy::cssSelector('button[type=submit]'))->click();
    $driver->wait(5)->until(WebDriverExpectedCondition::urlContains('/'));

    echo "OK registration+login: {$username}\n";
} finally {
    $driver->quit();
}

