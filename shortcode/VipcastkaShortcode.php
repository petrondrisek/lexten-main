<?php
namespace Lexten\Shortcode;

class VipcastkaShortcode{
    public function render($attributes){
        extract($attributes, EXTR_SKIP);
        ob_start();
        require('view/shortcodes/vipcastka.phtml');
        return ob_get_clean();
    }
}

?>