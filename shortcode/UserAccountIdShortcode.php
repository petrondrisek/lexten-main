<?php
namespace Lexten\Shortcode;

class UserAccountIdShortcode {

    public function render($attributes){
        return LOGGED_USER ? LOGGED_USER->getSteamId() : "<span class=\"red\">ACCOUNT_ID</span>";
    }

}

?>