<?php

function render_pagination(int $currentPage, int $pages, string $url): string 
{
    ob_start();
    require("view/components/pagination.phtml");
    return ob_get_clean();
}