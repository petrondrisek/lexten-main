<?php
namespace Lexten\Shortcode;

class InputShortcode {

    public function render($attributes){
        extract($attributes, EXTR_SKIP);
        ob_start();
        require('view/shortcodes/input.phtml');
        return ob_get_clean();
    }

}

?>