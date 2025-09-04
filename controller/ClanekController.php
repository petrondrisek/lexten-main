<?php
namespace Lexten\Controller;

use Lexten\Service\ArticleService;

final class ClanekController extends Controller {
    private const MODERATOR_GROUP = [1];

    public function __construct(
        private ArticleService $articleService
    ){
        parent::__construct();

        $this->view = "pages/Clanky/ClanekArchiv";
        $this->head["title"] = "Archiv článků";
        $this->asidePanel = false;
    }

    /**
     * /clanek/ -> /clanek/archiv
     */
    public function index(){
        $this->redirect(PUBLIC_URL . "/clanek/archiv");
    }

    /** 
     * /clanek/archiv
    */
    public function archivAction(){
        $this->view = "pages/Clanky/ClanekArchiv";

        $page = $this->urlParams[2] ?? 1;
        $limit = 10;
        $this->data = [
            "articles" => $this->articleService->getArticles(($page - 1) * $limit, $limit),
            "page" => $page,
            "pages" => ceil($this->articleService->getArticlesCount() / $limit)
        ];
    }

    /**
     * GET: /clanek/add
     */
    public function addAction() {
        if(!$this->checkPermission(self::MODERATOR_GROUP))
            throw new \Exception("Nemáte dostatečné oprávnění.");

        $this->view = "pages/Clanky/ClanekAdd";
        $this->head["title"] = "Přidání článku";
        $this->data = [];
    }

    /**
     * POST: /clanek/add
     */
    public function addActionPost() {
        if(!$this->checkPermission(self::MODERATOR_GROUP))
            throw new \Exception("Nemáte dostatečné oprávnění.");

        $article = $this->articleService->addArticle($this->requestData);
            
        $this->redirect(PUBLIC_URL . "/clanek/{$article->getSlug()}");
    }

    /**
     * GET: /clanek/edit/{slug}
     */
    public function editAction() {
        if(!$this->checkPermission(self::MODERATOR_GROUP))
            throw new \Exception("Nemáte dostatečné oprávnění.");

        $article = $this->articleService->getArticleBySlug($this->urlParams[2]);
        if(!$article)
            throw new \Exception("Stránka nenalezena.");

        $this->view = "pages/Clanky/ClanekEdit";
        $this->head["title"] = "Editace článku";
        $this->data = [
            "article" => $article
        ];
    }

    /**
     * POST: /clanek/edit/{slug}
     */
    public function editActionPost() {
        if(!$this->checkPermission(self::MODERATOR_GROUP))
            throw new \Exception("Nemáte dostatečné oprávnění.");
        
        $article = $this->articleService->editArticle($this->urlParams[2], $this->requestData);
            
        $this->redirect(PUBLIC_URL . "/clanek/{$article->getSlug()}");
    }

    /**
     * /clanek/{slug}
     */
    public function showAction() {
        $article = $this->articleService->getArticleBySlug($this->urlParams[1]);

        if(!$article)
            throw new \Exception("Stránka nenalezena.");

        $this->view = "pages/Clanky/Clanek";
        $this->head["title"] = $article->getTitle();
        $this->head["desc"] = mb_substr( strip_tags($article->getDescription() ?? ''), 0, 150, 'utf-8' ).'...';
        $this->data = [
            "article" => $article
        ];

        $links = glob('./asset/css/shortcodes/*.css');
        foreach($links as $link)
            $this->links[] = PUBLIC_URL . '/' . $link;

        $shortcodes = glob('./asset/js/shortcodes/*.js');
        foreach($shortcodes as $script)
            $this->scripts[] = PUBLIC_URL . '/' . $script;

        $this->articleService->addArticleView($article);
    } 

    /**
     * POST: /clanek/{slug}
     * $_POST["action"] = "publish"
     */
    public function publishActionPost() {
        if(!$this->checkPermission(self::MODERATOR_GROUP))
            throw new \Exception("Nemáte dostatečné oprávnění.");

        $this->articleService->publishArticle($this->urlParams[1]);
        $this->redirect(PUBLIC_URL . "/clanek/{$this->urlParams[1]}");
    }

    /**
     * POST: /clanek/{slug}
     * $_POST["action"] = "delete"
     */
    public function deleteActionPost() {
        if(!$this->checkPermission(self::MODERATOR_GROUP))
            throw new \Exception("Nemáte dostatečné oprávnění.");

        $this->articleService->deleteArticle($this->urlParams[1]);
        $this->redirect(PUBLIC_URL . "/clanek/archiv");
    }
}
