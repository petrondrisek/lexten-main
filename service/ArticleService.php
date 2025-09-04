<?php
namespace Lexten\Service;

use Cycle\ORM\ORM;
use Lexten\Model\Article;
use Lexten\Service\FileService;
use Lexten\Repository\ArticleRepository;

class ArticleService extends Service {
    public function __construct(
        ORM $orm, 
        private FileService $fileService,
        private ArticleRepository $articleRepository
    ) {
        parent::__construct($orm);
    }

    /**
     * Gets article by slug
     * 
     * @param string $slug
     * 
     * @return ?Article
     */
    public function getArticleBySlug(string $slug): ?Article
    {
        return $this->articleRepository->getArticleBySlug($slug);
    }

    /**
     * Get all published articles
     * 
     * @param int $offset
     * @param int $limit
     * 
     * @return Article[]
     */
    public function getArticles(int $offset, int $limit): array 
    {
        return $this->articleRepository->getArticles($offset, $limit);
    }

    /**
     * Get count of all articles
     * 
     * @return int
     */
    public function getArticlesCount(): int 
    {
        return $this->articleRepository->getArticlesCount();
    }

    /**
     * Add 1 view to article
     * 
     * @param Article $article
     * 
     * @return void
     */
    public function addArticleView(Article $article): void {
        $article->setViews($article->getViews() + 1);
        $this->saveEntity($article);
    }

    /**
     * Add new article
     * 
     * @param array $data
     * 
     * @return Article
     */
    public function addArticle(array $data): Article 
    {
        if(isset($data["image"]) && $data["image"]["tmp_name"] !== "") {
            $data["image"] = $this->fileService->uploadImage($data["image"]);
        }
        else $data["image"] = null;

        $article = new Article();

        $slug = slugify($data["title"]);
        while ($this->slugExists($slug)) {
            if (preg_match("/-([0-9]+)$/", $slug, $arr)) {
                $number = (int)$arr[1];
                $number++;
                $slug = preg_replace("/-([0-9]+)$/", "-{$number}", $slug);
            } else {
                $slug .= "-2";
            }
            $article->setSlug($slug);
        }
        $article->setSlug($slug);

        $article->setTitle($data["title"]);
        $article->setDescription($data["description"] ?? null);
        $article->setContent($data["content"]);
        $article->setAuthor(LOGGED_USER);
        $article->setPublished(false);
        $article->setImage($data["image"]);
        $article->setDate(new \DateTime());

        $this->saveEntity($article);

        return $article;
    }

    /**
     * Check if slug exists
     * 
     * @param string $slug
     * 
     * @return bool
     */
    private function slugExists(string $slug): bool {
        return $this->articleRepository->getArticleBySlug($slug) !== null;
    }

    /**
     * Deletes article
     * 
     * @param string $articleSlug
     * 
     * @return void
     * @throws \Exception: if article not found
     */
    public function deleteArticle(string $articleSlug): void 
    {
        $article = $this->articleRepository->getArticleBySlug($articleSlug);
        if(!$article)
            throw new \Exception("Článek nenalezen.");

        if($article->getImage())
            $this->fileService->deleteImage('.' . str_replace(PUBLIC_URL, "", $article->getImage()));
        
        $this->deleteEntity($article);
    }

    /**
     * Toggle publish article
     * 
     * @param string $articleSlug
     * 
     * @return void
     * @throws \Exception: if article not found
     */
    public function publishArticle(string $articleSlug): void 
    {
        $article = $this->articleRepository->getArticleBySlug($articleSlug);
        if(!$article)
            throw new \Exception("Článek nenalezen");

        $article->setPublished(!$article->getPublished());
        $this->saveEntity($article);
    }

    /**
     * Updates article
     * 
     * @param string $articleSlug
     * @param array $data
     * 
     * @return Article
     * @throws \Exception: if article not found
     */
    public function editArticle(string $articleSlug, array $data): Article
    {
        $article = $this->articleRepository->getArticleBySlug($articleSlug);
        if(!$article)
            throw new \Exception("Článek nenalezen");

        if(isset($data["image"]) && $data["image"]["tmp_name"] !== "") {
            $data["image"] = $this->fileService->uploadImage($data["image"]);
            $this->fileService->deleteImage('.' . str_replace(PUBLIC_URL, "", $article->getImage()));
        }
        else $data["image"] = null;

        $article->setTitle($data["title"]);
        $article->setDescription($data["description"]);
        $article->setContent($data["content"]);

        if($data["image"] !== null)
            $article->setImage($data["image"]);

        $this->saveEntity($article);
        return $article;
    }
}