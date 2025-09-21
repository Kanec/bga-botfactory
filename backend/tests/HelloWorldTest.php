<?php

/**
 * PHPUnit test for HelloWorld game logic.
 */

namespace BgaTemplateTest;

if (!defined('APP_GAMEMODULE_PATH')) {
    define('APP_GAMEMODULE_PATH', __DIR__ . '/../modules/');
}
use PHPUnit\Framework\TestCase;

class HelloWorldTest extends TestCase
{
    public function testGetAllDatasReturnsHelloMessage()
    {
        require_once __DIR__ . '/../modules/helloworld.game.php';
        $game = new \BgaTemplate\HelloWorld();
        $data = $game->getAllDatas();
        $this->assertArrayHasKey('helloMessage', $data);
        $this->assertEquals('Hello World from BGA PHP!', $data['helloMessage']);
    }
}
