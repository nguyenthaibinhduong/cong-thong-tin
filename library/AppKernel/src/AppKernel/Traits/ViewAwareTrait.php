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

    public function generateQuestionForExamByLevel($levelId = 0) {
        if (!$levelId):
            return [];
        endif;
        $qb = $this->em->getRepository(\AppEntity\AppQuestions::class)->createQueryBuilder('a', 'a.id');

        $qb->select('a.id,identity(a.category) category,a.isSpecial')->where("FIND_IN_SET('$levelId', a.levels) > 0");
        $items = $qb->getQuery()->getResult();
        $_cateItems = [];
        foreach ($items as $item):
            if ((int) $item['isSpecial']):
                if (!isset($_cateItems[0])):
                    $_cateItems[0] = [];
                endif;
                $_cateItems[0][] = $item['id'];
            else:
                if (!isset($_cateItems[$item['category']])):
                    $_cateItems[$item['category']] = [];
                endif;
                $_cateItems[$item['category']][] = $item['id'];
            endif;
        endforeach;
        $config = [];
        switch ($levelId):
            case 1: // A1
            case 2:// A
            case 3:// B1
                $config = [
                    0 => 1, // liệt
                    17 => 8, // quy định chung
                    12 => 8, // biển báo
                    11 => 6, //sa hình
                    15 => 1, //văn hoá
                    14 => 1, // kỹ thuật
                ];
                break;
            case 4: // bằng B 30 câu
                $config = [
                    0 => 1, // liệt
                    17 => 8, // quy định chung
                    12 => 9, // biển báo
                    11 => 9, //sa hình
                    13 => 1, //cấu tạo sửa chữa
                    15 => 1, //văn hoá
                    14 => 1, // kỹ thuật
                ];
                break;
            case 5: // bằng C1 30 câu
                $config = [
                    0 => 1, // liệt
                    17 => 10, // quy định chung
                    12 => 10, // biển báo
                    11 => 10, //sa hình
                    13 => 1, //cấu tạo sửa chữa
                    15 => 1, //văn hoá
                    14 => 2, // kỹ thuật
                ];
                break;
            case 6: // bằng C 40 câu
                $config = [
                    0 => 1, // liệt
                    17 => 10, // quy định chung
                    12 => 14, // biển báo
                    11 => 11, //sa hình
                    13 => 1, //cấu tạo sửa chữa
                    15 => 1, //văn hoá
                    14 => 2, // kỹ thuật
                ];
                break;
            default: // D1, D2, D, BE, C1E, CE, D1E, D2E, DE => 45 câu
                $config = [
                    0 => 1, // liệt
                    17 => 10, // quy định chung
                    12 => 16, // biển báo
                    11 => 14, //sa hình
                    13 => 1, //cấu tạo sửa chữa
                    15 => 1, //văn hoá
                    14 => 2, // kỹ thuật
                ];
                break;

        endswitch;
        $qids = [];
        foreach ($config as $id => $limit):
            $qids = $this->getRandomItem($_cateItems[$id], $limit, $qids);
        endforeach;
        return $qids;
    }

    public function getRandomItem($arr = [], $limit = 1, $exclude = []) {
        // Lấy index ngẫu nhiên
        if ($arr && $limit):
            $randomIndex = array_rand($arr);
            $randomElement = $arr[$randomIndex];
            if (in_array($randomElement, $exclude)):
                $exclude = $this->getRandomItem($arr, $limit, $exclude);
            else:
                $exclude[] = $randomElement;
                $limit--;
                if ($limit):
                    $exclude = $this->getRandomItem($arr, $limit, $exclude);
                endif;
            endif;
        endif;

        return $exclude;
    }
}
