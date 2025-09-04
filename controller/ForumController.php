<?php
namespace Lexten\Controller;

use Lexten\Model\CommunityPost;
use Lexten\Service\CommunityService;
use Lexten\Service\LoggerService;

final class ForumController extends Controller {
    public function __construct(
        private CommunityService $communityService,
        private LoggerService $logger
    ){
        $this->view = "pages/Forum/ForumMain";
        $this->asidePanel = true;
        $this->scripts = [PUBLIC_URL . "/asset/js/main.js"];
    }

    public function index() {
        $this->view = "pages/Forum/ForumMain";
        $this->head["title"] = "Forum";

        $section = $this->communityService->getSections(null);

        $this->data = [
            "section" => $section,
        ];
    }

    /**
     * GET: /forum/sekce/{?section}
     */
    public function sekceAction() {
        if(!isset($this->urlParams[2]) || empty($this->urlParams[2]))
            throw new \Exception("Stránka nenalezena.");

        // Redirect this action -> sekceAddAction ( /forum/sekce/add )
        if($this->urlParams[2] === "add")
            return $this->{"sekceAddAction" . ($this->method === "POST" ? "Post" : "")}();

        // Render sekce
        $this->view = "pages/Forum/ForumSection";

        $page = $this->urlParams[3] ?? '1';
        $limit = 10;
        $topics = $this->communityService->getTopics($this->urlParams[2], ((int)$page - 1) * $limit, $limit);
        
        $this->head["title"] = "Sekce";
        $this->data = [
            "section" => $this->urlParams[2],
            "pages" => ceil($this->communityService->getTopicsCount($this->urlParams[2]) / $limit),
            "page" => $page,
            "topics" => $topics
        ];
    }

    /**
     * GET: /forum/sekce/add/{?section}
     */
    public function sekceAddAction() {
        if(!$this->isLogged())
            throw new \Exception("Pro přidávání topicu je nutné být přihlášen.");

        if(!isset($this->urlParams[3]) || empty($this->urlParams[3]))
            throw new \Exception("Stránka nenalezena.");

        $section = $this->communityService->getSection($this->urlParams[3]);
        if(!$section || !$this->checkPermission($section->getIsAllowedToCreatePost()))
            throw new \Exception("Nemáte dostatečné oprávnění pro přidávání příspěvků.");

        $this->view = "pages/Forum/TopicAdd";
        $this->head["title"] = "Přidání přispěvku";
        $this->data = [
            "section" => $this->urlParams[3]
        ];
    }

    /**
     * POST: /forum/sekce/add/{?section}
     */
    public function sekceAddActionPost() {
        if(!$this->isLogged())
            throw new \Exception("Pro přidávání topicu je nutné být přihlášen.");

        $section = $this->communityService->getSection($this->urlParams[3]);
        if(!$section || !$this->checkPermission($section->getIsAllowedToCreatePost()))
            throw new \Exception("Nemáte dostatečné oprávnění pro přidávání příspěvků.");

        try {
            $post = $this->communityService->addPost($this->requestData);

            header("Location: ".PUBLIC_URL."/forum/topic/" . $post->getId());
        } catch (\Exception $e) {
            $this->sendFlashMessage($e->getMessage(), "error");

            // Render topic as normal
            $this->sekceAddAction();
        }
    }

    /**
     * GET: /forum/topic/{?topic}
     */
    public function topicAction() {
        if(!isset($this->urlParams[2]) || empty($this->urlParams[2]))
            throw new \Exception("Stránka nenalezena.");

        // Render topic
        $this->view = "pages/Forum/ForumTopic";
        $page = $this->urlParams[3] ?? 1;
        $limit = 10;
        $posts = $this->communityService->getPosts($this->urlParams[2], ($page - 1) * $limit, $limit);

        if(!count($posts))
            throw new \Exception("Stránka nenalezena.");

        $topicTitle = str_replace("Re:", "", $posts[0]["post"]->getTitle());
        $this->head["title"] = $topicTitle . " - Forum";
        $this->data = [
            "topic" => $this->urlParams[2],
            "topicTitle" => $topicTitle,
            "posts" => $posts,
            "pages" => ceil(($this->communityService->getPostsCount($this->urlParams[2]) + 1) / $limit),
            "page" => $page,
            "reactionIcons" => [
                "far fa-thumbs-up",
                "far fa-thumbs-down",
                "far fa-laugh-squint",
                "fas fa-angry",
                "fas fa-heart"
            ]
        ];
    }

    /**
     * POST: /forum/topic/{topic}
     * $_POST["action"] = "postAdd"
     */
    public function postAddActionPost() {
        if(!$this->isLogged())
            throw new \Exception("Pro přidávání topicu je nutné být přihlášen.");

        $topic = $this->communityService->getTopic($this->urlParams[2]);
        if(!$topic || !$this->checkPermission($topic->getSection()->getIsAllowedToReplyPost()))
            throw new \Exception("Nemáte dostatečné oprávnění pro přidávání příspěvků.");

        try {
            $post = $this->communityService->addPost($this->requestData);

            header("Location: ".PUBLIC_URL."/forum/topic/" . $post->getCommentOfPost()->getId());
            
        } catch (\Exception $e) {
            $this->sendFlashMessage($e->getMessage(), "error");

            // Render topic as normal
            $this->topicAction();
        }
    }

    /**
     * POST: /forum/topic/{topic}
     * $_POST["action"] = "postEdit"
     */
    public function postEditActionPost() {
        if(!$this->isLogged())
            throw new \Exception("Pro přidávání topicu je nutné být přihlášen.");

        $topic = $this->communityService->getTopic($this->urlParams[2]);
        if(!$topic || !$this->checkPermission($topic->getSection()->getIsAllowedToModerate()))
            throw new \Exception("Nemáte dostatečné oprávnění pro správu příspěvků.");

        try {
            $post = $this->communityService->editPost($this->requestData);

            $page = $this->urlParams[3] ?? 1;
            header("Location: ".PUBLIC_URL."/forum/topic/" . ($post->getCommentOfPost() ? $post->getCommentOfPost()->getId() : $post->getId()) . "/" . $page);

        } catch (\Exception $e) {
            $this->sendFlashMessage($e->getMessage(), "error");
            
            // Render topic as normal
            $this->topicAction();
        }
    }

    /**
     * POST: /forum/topic/{topic}
     * $_POST["action"] = "postDelete"
     */
    public function postDeleteActionPost() {
        if(!$this->isLogged())
            throw new \Exception("Pro přidávání topicu je nutné být přihlášen.");

        if(!isset($this->requestData["id"]))
            throw new \Exception("Nepodařilo se správně identifikovat příspěvek.");

        $topic = $this->communityService->getTopic($this->urlParams[2]);
        if(!$topic || !$this->checkPermission($topic->getSection()->getIsAllowedToModerate()))
            throw new \Exception("Nemáte dostatečné oprávnění pro správu příspěvků.");

        $this->communityService->deletePost($this->requestData["id"]);

        $page = $this->urlParams[3] ?? 1;

        $this->redirect(PUBLIC_URL . "/forum");
    }

    /**
     * POST: /forum/topic/{topic}
     * $_POST["action"] = "postLock"
     */
    public function postLockActionPost() {
        if(!$this->isLogged())
            throw new \Exception("Pro přidávání topicu je nutné být přihlášen.");

        $topic = $this->communityService->getTopic($this->urlParams[2]);
        if(!$topic || !$this->checkPermission($topic->getSection()->getIsAllowedToModerate()))
            throw new \Exception("Nemáte dostatečné oprávnění pro správu příspěvků.");

        $this->communityService->lockTopic($this->urlParams[2]);

        $this->redirect(PUBLIC_URL . "/forum/topic/" . $this->urlParams[2]);
    }

    /**
     * POST: /forum/react
     */
    public function reactActionPost() {
        try {
            if(!$this->isLogged())
                throw new \Exception("Pro přidání reakce je nutné být přihlášen.");

            $this->communityService->addUserReaction($this->requestData);

            echo json_encode(["success" => true]);
        } catch (\Exception $e) {
            echo json_encode(["error" => $e->getMessage()]);
        }

        exit();
    }

    /**
     * GET: /forum/{?param}
     */
    public function showAction() {
        throw new \Exception("Stránka nenalezena.");
    }
}
?>