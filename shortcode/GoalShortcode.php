<?php
namespace Lexten\Shortcode;

class GoalShortcode {
    public function __construct(){}

    public function render($attributes){
        extract($attributes, EXTR_SKIP);
        ob_start();
        require('view/shortcodes/goal.phtml');        
        return ob_get_clean();
    }

}

?>