<?php
namespace Lexten\Controller;

use Lexten\Repository\SmChatRepository;

final class ChatlogController extends Controller {
    public function __construct(
        private SmChatRepository $smChatRepository
    ){
        $this->view = "pages/Chatlog/Main";
        $this->head["title"] = "Chatlog";
    }

    /**
     * /chatlog/ -> /chatlog/1
     */
    public function index() {
        $this->redirect(PUBLIC_URL . "/chatlog/1");
    }

    /**
     * /chatlog/{page}
     */
    public function showAction() {
        $limit = 20;
        $page = $this->urlParams[1] ?? 1;

        $this->data = [
            "page" => $page,
            "pages" => ceil($this->smChatRepository->getMessagesCount() / $limit),
            "messages" => $this->smChatRepository->getMessages(($page - 1) * $limit, $limit)
        ];
    }

}