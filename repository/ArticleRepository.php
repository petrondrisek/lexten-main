<?php
namespace Lexten\Repository;

use Cycle\ORM\ORM;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;
use Lexten\Model\Article;

class ArticleRepository extends Repository
{
    public function __construct(ORM $orm){
        parent::__construct(new Select($orm, Article::class));
    }

    public function find(int $id): ?Article
    {
        return $this->findOne(['id' => $id]);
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
        return $this->select()
                        ->where('published', 1)
                        ->orderBy('id', 'DESC')
                        ->limit($limit)
                        ->offset($offset)
                        ->fetchAll();
    }

    /**
     * Get count of all articles
     * 
     * @return int
     */
    public function getArticlesCount(): int {
        return $this->select()->count();
    }

    /**
     * Get article by slug
     * 
     * @param string $slug
     * 
     * @return ?Article
     */
    public function getArticleBySlug(string $slug): ?Article 
    {
        return $this->findOne(['slug' => $slug]);
    }
}