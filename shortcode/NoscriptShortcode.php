<?php
namespace Lexten\Shortcode;

class NoscriptShortcode {

    public function render($attributes){
        extract($attributes, EXTR_SKIP);
        ob_start();
        require('view/shortcodes/noscript.phtml');        
        return ob_get_clean();
    }

}

?>