<?php
namespace Lexten\Controller;

use Lexten\Service\DemsService;

final class DemaController extends Controller{
    public function __construct(
        private DemsService $demsService
    ){
        $this->view = "pages/Dema/Main";
        $this->head["title"] = "Dema";
        $this->links = [PUBLIC_URL . "/asset/css/dems.css"];

        $this->data = [
            "demos" => $this->demsService->getDems()
        ];
    }

    /**
     * /dema
     */
    public function index() {}

    /**
     * /dema/{param}
    */
    public function showAction() {}

}

?>