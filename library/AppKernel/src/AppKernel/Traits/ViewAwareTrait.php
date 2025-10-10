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
            return [];
        endif;
        $_blockconfig = $category->getAttr();
        $blockconfig = [];
        if ($_blockconfig):
            $blockconfig = json_decode($_blockconfig, true);
        endif;
        $_urlRss = (array) ($blockconfig['urlrss'] ?? []);
        $totalLink = count($_urlRss);
        if (!$totalLink):
            return [];
        endif;
        $modulus = 50 % $totalLink; // dư
        $floor = floor(50 / $totalLink);
        $lastUpdate = $blockconfig['lastUpdate'] ?? '';
        if ($lastUpdate):
            $lastTimeUpdated = new \DateTime();
            $lastTimeUpdated->sub(new \DateInterval('PT60M')); // 15p
            $lastUpdate = new \DateTime($lastUpdate);
            if ($lastUpdate > $lastTimeUpdated):
                return $this->em->getRepository(\AppEntity\AppFeeds::class)->createQueryBuilder('a')
                                ->select('a.id,a.title,a.description,a.content,a.image,a.thumb,a.link,a.pubDate')
                                ->where('a.category = ' . $category->getId())
                                ->orderBy('a.pubDate', 'desc')
                                ->getQuery()->getResult();
            endif;
        endif;
        foreach ($_urlRss as $urlRss):
            $fetcher = new \AppKernel\Plugin\Rss\RssFetcher($urlRss);

            $articles = $fetcher->fetch();
            if ($articles):
                $this->em->createQueryBuilder()->delete(\AppEntity\AppFeeds::class, 'au')->where('au.category = ' . $category->getId())->getQuery()->execute();
                foreach ($articles as $counter => $article):
                    if ($modulus):
                        if ($floor == ($counter - 1)):
                            break; // mỗi url lấy đủ bài
                        endif;
                    else:
                        if ($floor == ($counter)):
                            break; // mỗi url lấy đủ bài
                        endif;
                    endif;
                    $article['content'] = $article['description'];
                    $article['description'] = html_entity_decode(strip_tags($article['description']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $article['pubDate'] = ($article['pubDate'] ?? false) ? new \DateTime($article['pubDate']) : null;
                    $article['updated'] = ($article['updated'] ?? false) ? new \DateTime($article['updated']) : null;
                    $article['category'] = $category;

                    $item = new \AppEntity\AppFeeds();
                    foreach ($article as $key => $value):
                        $field = 'set' . ucfirst($key);
                        if (method_exists($item, $field)):
                            $item->$field($value);
                        endif;
                    endforeach;
                    $this->em->persist($item);

                endforeach;
                if ($modulus):
                    $modulus--;
                endif;
            endif;
        endforeach;
        try {

            $now = new \DateTime();
            $blockconfig['lastUpdate'] = $now->format('Y-m-d H:i:s');
            $category->setAttr(json_encode($blockconfig));
            $this->em->persist($category);
            $this->flush();
        } catch (Exception $ex) {
            echo '<pre>';
            print_r($ex);
            echo '</pre>';
            exit;
        }
        return $this->em->getRepository(\AppEntity\AppFeeds::class)->createQueryBuilder('a')
                        ->select('a.id,a.title,a.description,a.content,a.image,a.thumb,a.link,a.pubDate')
                        ->where('a.category = ' . $category->getId())
                        ->orderBy('a.pubDate', 'desc')
                        ->getQuery()->getResult();
    }

    public function getYoutubeFeedByCategory(\AppEntity\AppCategories $category, $limit = 10) {
        if (!$category):
            return [];
        endif;
        $_blockconfig = $category->getAttr();
        $blockconfig = [];
        if ($_blockconfig):
            $blockconfig = json_decode($_blockconfig, true);
        endif;
        $channelId = $blockconfig['channelId'] ?? '';
        if (!$channelId):
            return [];
        endif;
        $urlRss = 'https://www.youtube.com/feeds/videos.xml?channel_id=' . $channelId;
        $lastUpdate = $blockconfig['lastUpdate'] ?? '';
        if ($lastUpdate):
            $lastTimeUpdated = new \DateTime();
            $lastTimeUpdated->sub(new \DateInterval('PT60M')); // 15p
            $lastUpdate = new \DateTime($lastUpdate);
            if ($lastUpdate > $lastTimeUpdated):
                return $this->em->getRepository(\AppEntity\AppYoutubeFeeds::class)->createQueryBuilder('a')
                                ->select('a.id,a.title,a.url,a.ytId,a.image,a.published')->where('a.category = ' . $category->getId())
                                ->orderBy('a.published', 'desc')
                                ->addOrderBy('a.id', 'desc')
                                ->setMaxResults($limit)
                                ->getQuery()->getResult();
            endif;
        endif;
        $fetcher = new \AppKernel\Plugin\Rss\RssFetcher($urlRss);
        $items = [];
        $articles = $fetcher->youtubeFetch();

        if ($articles):
            foreach ($articles as $article):
                $item = $this->em->getRepository(\AppEntity\AppYoutubeFeeds::class)->findOneBy(['ytId' => $article['ytId']]);
                if (!$item):
                    $item = new \AppEntity\AppYoutubeFeeds();
                endif;
                $items[] = $article;
                $article['category'] = $category;
                foreach ($article as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);

            endforeach;
        endif;

        try {

            $now = new \DateTime();
            $blockconfig['lastUpdate'] = $now->format('Y-m-d H:i:s');
            $category->setAttr(json_encode($blockconfig));
            $this->em->persist($category);
            $this->flush();
            $limited = array_slice($items, 0, $limit);
            return $limited;
        } catch (Exception $ex) {
            echo '<pre>';
            print_r($ex);
            echo '</pre>';
            exit;
        }
        exit;
    }
}
