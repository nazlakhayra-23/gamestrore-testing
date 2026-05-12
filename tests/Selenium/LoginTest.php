<?php

namespace Tests\Selenium;

use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\WebDriverBy;
use PHPUnit\Framework\TestCase;

class LoginTest extends TestCase
{
    protected RemoteWebDriver $driver;

    protected function setUp(): void
    {
        $host = 'http://localhost:9515';

        $this->driver = RemoteWebDriver::create(
            $host,
            DesiredCapabilities::chrome()
        );
    }

    public function testLoginPageLoads(): void
    {
        $this->driver->get('http://localhost:8080/login');

        $this->assertStringContainsString(
            'Login',
            $this->driver->getPageSource()
        );
    }

    public function testUserCanInputEmail(): void
    {
        $this->driver->get('http://localhost:8080/login');

        $emailInput = $this->driver->findElement(
            WebDriverBy::name('email')
        );

        $emailInput->sendKeys('user@mail.com');

        $this->assertEquals(
            'user@mail.com',
            $emailInput->getAttribute('value')
        );
    }

    public function testUserCanInputPassword(): void
    {
        $this->driver->get('http://localhost:8080/login');

        $passwordInput = $this->driver->findElement(
            WebDriverBy::name('password')
        );

        $passwordInput->sendKeys('123456');

        $this->assertEquals(
            '123456',
            $passwordInput->getAttribute('value')
        );
    }

    public function testLoginButtonExists(): void
    {
        $this->driver->get('http://localhost:8080/login');

        $button = $this->driver->findElement(
            WebDriverBy::tagName('button')
        );

        $this->assertNotNull($button);
    }

    protected function tearDown(): void
    {
        $this->driver->quit();
    }
}