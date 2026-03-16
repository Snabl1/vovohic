<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;

$driver = Sel::driver();
$base = Sel::baseUrl();

$adminUser = getenv('ADMIN_USER') ?: 'admin';
$adminPass = getenv('ADMIN_PASS') ?: 'admin123';

$title = 'Selenium Post ' . date('His');

try {
    // Admin login
    $driver->get($base . '/admin/login');
    $driver->findElement(WebDriverBy::name('username'))->sendKeys($adminUser);
    $driver->findElement(WebDriverBy::name('password'))->sendKeys($adminPass);
    $driver->findElement(WebDriverBy::cssSelector('button[type=submit]'))->click();
    $driver->wait(5)->until(WebDriverExpectedCondition::urlContains('/admin'));

    // Create post
    $driver->get($base . '/admin/posts/new');
    $driver->findElement(WebDriverBy::name('title'))->sendKeys($title);

    $sel = $driver->findElement(WebDriverBy::name('category_id'));
    $opts = $sel->findElements(WebDriverBy::cssSelector('option'));
    if (count($opts) < 2) {
        throw new RuntimeException('No categories in select.');
    }
    $opts[1]->click();

    $driver->findElement(WebDriverBy::name('content'))->sendKeys("Test content\nFrom selenium.");
    $driver->findElement(WebDriverBy::cssSelector('button[type=submit]'))->click();

    // Check appears (on post page)
    $driver->wait(5)->until(WebDriverExpectedCondition::urlContains('/post?id='));
    $h1 = $driver->findElement(WebDriverBy::cssSelector('h1.h1'))->getText();
    if (trim($h1) !== $title) {
        throw new RuntimeException('Title mismatch.');
    }

    // Check on home feed
    $driver->get($base . '/');
    $driver->wait(5)->until(WebDriverExpectedCondition::presenceOfElementLocated(WebDriverBy::xpath("//*[contains(text(), '{$title}')]")));

    echo "OK create post: {$title}\n";
} finally {
    $driver->quit();
}

