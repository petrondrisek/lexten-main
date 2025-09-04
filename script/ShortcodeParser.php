<?php
class ShortcodeParser 
{
    /**
     * Supported formats:
     * [shortcode]
     * [shortcode attr="value"]
     * [shortcode attr="value" attr2="value2"]
     * [shortcode attr='value' attr2=value]
     */
    public static function parse(string $content): array 
    {
        $pattern = '/\[(\w+)([^\]]*)\]/';
        preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);
        
        $shortcodes = [];
        
        foreach ($matches as $match) {
            $shortcode = [
                'full_match' => $match[0],
                'tag' => $match[1],
                'attributes' => self::parseAttributes($match[2] ?? ''),
                'position' => strpos($content, $match[0])
            ];
            
            $shortcodes[] = $shortcode;
        }
        
        return $shortcodes;
    }

    private static function parseAttributes(string $attributeString): array 
    {
        $attributes = [];
        $attributeString = trim($attributeString);
        
        if (empty($attributeString)) {
            return $attributes;
        }
        
        $pattern = '/(\w+)=(["\'])(.*?)\2|(\w+)=([^\s"\']+)/';
        preg_match_all($pattern, $attributeString, $matches, PREG_SET_ORDER);
        
        foreach ($matches as $match) {
            $attributes[$match[1]] = $match[3];
        }
        
        return $attributes;
    }
    
    public static function replace(string $content, callable $callback): string 
    {
        $shortcodes = self::parse($content);
        
        foreach (array_reverse($shortcodes) as $shortcode) {
            $replacement = $callback($shortcode);
            $content = substr_replace(
                $content, 
                $replacement, 
                $shortcode['position'], 
                strlen($shortcode['full_match'])
            );
        }
        
        return $content;
    }
}
