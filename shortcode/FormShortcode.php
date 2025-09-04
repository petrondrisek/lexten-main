<?php
namespace Lexten\Shortcode;

class FormShortcode {

    public function render($attributes){
        extract($attributes, EXTR_SKIP);
        ob_start();
            if($attributes["type"] == "vip-fakaheda")
                require('view/shortcodes/form_fakaheda.phtml');
        return ob_get_clean();
    }
}