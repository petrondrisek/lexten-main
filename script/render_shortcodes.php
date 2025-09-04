<?php
require('script/ShortcodeParser.php');

function render_shortcodes(string $content): string
{
    global $containerDI;

    $parser = ShortcodeParser::parse($content);

    foreach($parser as $i => $shortcode){
        try{
            $class = "Lexten\\Shortcode\\" . ucfirst($shortcode["tag"]).'Shortcode';
            
            if(!class_exists($class)) 
                continue;
            
            $class = $containerDI->get($class);
            $content = str_replace($shortcode["full_match"], $class->render($shortcode["attributes"]), $content);
        } catch (Exception $e){
            // TODO: ošetřit [libovolný vstup] - nyní vykresluje jen shortcodes, které existují bez chyby.
            //$content = str_replace($shortcode["full_match"], "<div class='error'>".$e->getMessage()."</div>", $content);
        }
    }

    return $content;
}