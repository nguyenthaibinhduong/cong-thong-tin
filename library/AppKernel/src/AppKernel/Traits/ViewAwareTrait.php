<?php

namespace AppKernel\Traits;

use Laminas\View\Model\ViewModel;

trait ViewAwareTrait {

    public function replaceLinkFile($content) {
        if (!$content || !is_string($content)):
            return '';
        endif;
        $uri = $this->request->getUri();
        $scheme = $uri->getScheme();
        $host = $uri->getHost();
        $replacement = 'src="/filemanager/userfiles';
        $replacementlink = 'href="/';
        $patterns = [
            '/src=\"\.\.\/\.\.\/\.\.\/filemanager\/userfiles/',
            '/src=\"\.\.\/\.\.\/filemanager\/userfiles/',
            '/src=\"\.\.\/filemanager\/userfiles/',
            '/src=\"\/filemanager\/userfiles/',
            '/src=\"filemanager\/userfiles/',
            sprintf('/src=\"%s:\/\/%s\/filemanager\/userfiles/', $scheme, $host),
            sprintf('/href=\"%s:\/\/%s\//', $scheme, $host),
        ];
        $replacements = [
            $replacement,
            $replacement,
            $replacement,
            $replacement,
            $replacement,
            $replacement,
            $replacementlink
        ];
        return preg_replace($patterns, $replacements, $content);
    }

    public function getFeedByCategory(\AppEntity\AppCategories $category) {
        if (!$category):
            return;
        endif;
        $_blockconfig = $category->getAttr();
        $blockconfig = [];
        if ($_blockconfig):
            $blockconfig = json_decode($_blockconfig, true);
        endif;
        $urlRss = $blockconfig['urlrss'] ?? '';
        if (!$urlRss):
            return;
        endif;
        $fetcher = new \AppKernel\Plugin\Rss\RssFetcher($urlRss);
//        $fetcher = new \AppKernel\Plugin\Rss\RssFetcher('https://www.sggp.org.vn/rss/thegioi-143.rss');
        $articles = $fetcher->fetch();
        if ($articles):
            $this->em->createQueryBuilder()->delete(\AppEntity\AppFeeds::class, 'au')->where('a.category = '.$category->getId())->getQuery()->execute();
            foreach ($articles as $article):
                $article['content'] = $article['description'];
                $article['description'] = html_entity_decode(strip_tags($article['description']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $article['category'] = $category;
                $item = new \AppEntity\AppFeeds();
                foreach ($article as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        if (in_array($key, ['pubDate', 'updated'])):
                            $value = ($value) ? new \DateTime($value) : null;
                        endif;
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);

            endforeach;
        endif;

        try {
            $this->flush();
        } catch (Exception $ex) {
            echo '<pre>';
            print_r($ex);
            echo '</pre>';
            exit;
        }
        exit;
    }
}
