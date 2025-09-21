<?php

/**
 * Game state machine for HelloWorld game (BGA template).
 * Define all game states and transitions here.
 */

$machinestates = [
    // Example initial state
    1 => [
        'name' => 'gameSetup',
        'description' => clienttranslate('Game setup'),
        'type' => 'manager',
        'action' => 'stGameSetup',
        'transitions' => ['next' => 2],
    ],
    // Add more states as needed
];
