<?php

/**
 * BGA Studio module template
 * See BGA Studio documentation for more details: https://en.doc.boardgamearena.com/Studio:_Game_framework
 */

namespace BgaTemplate;

require_once(\APP_GAMEMODULE_PATH . 'table/table.game.php');

/**
 * Class HelloWorld
 * Main game logic for the BGA module. Extend TableGame and implement required methods.
 */

class HelloWorld extends \TableGame
{
    /**
     * Constructor: initialize game state labels and call parent constructor.
     */
    public function __construct()
    {
        parent::__construct();
        self::initGameStateLabels([]); // Add custom game state labels here
    }

    /**
     * Return the game name (matches the module folder name)
     */
    protected function getGameName()
    {
        return "helloworld";
    }

    /**
     * Setup initial game state (called at game start)
     * @param array $players
     * @param array $options
     */
    protected function setupNewGame($players, $options = [])
    {
        // Setup code here
    }

    /**
     * Provide data to the frontend (called on page load)
     * @return array
     */
    public function getAllDatas()
    {
        return [
            'helloMessage' => 'Hello World from BGA PHP!'
        ];
    }
}
