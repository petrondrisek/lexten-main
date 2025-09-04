<?php
namespace Lexten\Controller;

final class ChybaController extends Controller {
    public function __construct(){
        $this->head["title"] = "Chyba";
        $this->view = "pages/Chyba";
    }

    public function index() {}

    public function showAction() {}
}

?>