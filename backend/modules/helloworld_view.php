<?php

/**
 * BGA Studio view file template
 * Copy and edit this file for your game implementation.
 */

namespace BgaTemplate;

require_once(APP_BASE_PATH . "/module/Table/TableView.php");

class ViewHelloworldHelloworld extends \TableView
{
    public function __construct()
    {
        parent::__construct();
        $this->view = "helloworld_helloworld";
        self::trace("Complete reinitialization of board game view");
    }

    public function buildPage()
    {
        // Example: assign variables to the template
        // $this->tpl['MY_VARIABLE'] = $value;
    }
}
