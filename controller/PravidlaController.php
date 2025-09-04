<?php
namespace Lexten\Controller;

use Lexten\Service\FileService;

final class PravidlaController extends Controller {
    private const MODERATOR_GROUP = [1];

    public function __construct(private FileService $fileService)
    {
        $this->view = "pages/Pravidla/Main";
        $this->head["title"] = "Pravidla";
        $this->scripts = [PUBLIC_URL . "/asset/js/pravidla.js"];
    }

    /**
     * /pravidla
     */
    public function index() {}

    /**
     * GET: /pravidla/edit
     */
    public function editAction() {
        if(!$this->checkPermission(self::MODERATOR_GROUP))
            throw new \Exception("Nemáte dostatečné oprávnění.");

        $this->view = "pages/Pravidla/Edit";
    }

    /**
     * POST: /pravidla/edit
     * $_POST["action"] = "edit"
     */
    public function editActionPost() {
        if(!$this->checkPermission(self::MODERATOR_GROUP))
            throw new \Exception("Nemáte dostatečné oprávnění.");

        $this->fileService->writeFile("view/pages/Pravidla/pravidla.html", $this->requestData["content"]);

        $this->redirect(PUBLIC_URL . "/pravidla");
    }

    /**
     * /pravidla/{param}
     */
    public function showAction() {}
}

?>