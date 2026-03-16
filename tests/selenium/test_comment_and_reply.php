<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;

$driver = Sel::driver();
$base = Sel::baseUrl();

$u1 = Sel::uniqueUsername('c1');
$u2 = Sel::uniqueUsername('c2');
$pass = 'secret123';

try {
    // Register user1
    $driver->get($base . '/register');
    $driver->findElement(WebDriverBy::name('username'))->sendKeys($u1);
    $driver->findElement(WebDriverBy::name('password'))->sendKeys($pass);
    $driver->findElement(WebDriverBy::name('password2'))->sendKeys($pass);
    $driver->findElement(WebDriverBy::cssSelector('button[type=submit]'))->click();
    $driver->wait(5)->until(WebDriverExpectedCondition::urlContains('/'));

    // Ensure there's at least one post (open first card title)
    $driver->get($base . '/');
    $first = $driver->findElement(WebDriverBy::cssSelector('.card__title'));
    $first->click();
    $driver->wait(5)->until(WebDriverExpectedCondition::urlContains('/post?id='));

    // Comment by user1
    $text1 = 'Hello from ' . $u1;
    $ta = $driver->findElement(WebDriverBy::id('commentContent'));
    $ta->sendKeys($text1);
    $driver->findElement(WebDriverBy::cssSelector('#commentForm button[type=submit]'))->click();
    $driver->wait(5)->until(WebDriverExpectedCondition::presenceOfElementLocated(WebDriverBy::xpath("//*[contains(text(), '{$text1}')]")));

    // Logout
    $driver->get($base . '/logout');

    // Register user2
    $driver->get($base . '/register');
    $driver->findElement(WebDriverBy::name('username'))->sendKeys($u2);
    $driver->findElement(WebDriverBy::name('password'))->sendKeys($pass);
    $driver->findElement(WebDriverBy::name('password2'))->sendKeys($pass);
    $driver->findElement(WebDriverBy::cssSelector('button[type=submit]'))->click();
    $driver->wait(5)->until(WebDriverExpectedCondition::urlContains('/'));

    // Open same post from history
    $driver->navigate()->back();
    $driver->navigate()->back();
    $driver->wait(5)->until(WebDriverExpectedCondition::urlContains('/post?id='));

    // Reply to first comment
    $reply = $driver->findElement(WebDriverBy::cssSelector('.reply'));
    $reply->click();
    $text2 = 'Reply from ' . $u2;
    $driver->findElement(WebDriverBy::id('commentContent'))->sendKeys($text2);
    $driver->findElement(WebDriverBy::cssSelector('#commentForm button[type=submit]'))->click();

    $driver->wait(5)->until(WebDriverExpectedCondition::presenceOfElementLocated(WebDriverBy::xpath("//*[contains(text(), '{$text2}')]")));

    echo "OK comment+reply: {$u1}, {$u2}\n";
} finally {
    $driver->quit();
}

