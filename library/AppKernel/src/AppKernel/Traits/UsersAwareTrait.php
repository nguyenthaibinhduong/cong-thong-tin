<?php

namespace AppKernel\Traits;

trait UsersAwareTrait {

    public function generatorAccessToken($leng = 64) {
        return bin2hex(openssl_random_pseudo_bytes($leng));
    }

    public function generatorToken($data = '') {
        $now = new \DateTime();
//        $expired->add(new \DateInterval('P' . $dateExpired . 'D'));
        return $this->encrypt_decrypt('encrypt', $data . '|' . $now->getTimestamp());
//        return bin2hex(openssl_random_pseudo_bytes($leng));
    }

    function encrypt_decrypt($action = 'encrypt', $string = '') {
        $output = '';
        $encrypt_method = "AES-256-CBC";
        $secret_key = 'HOMEANDLIFE';
        $secret_iv = '0969801381';
        // hash
        $key = hash('sha256', $secret_key);

        // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
        $iv = substr(hash('sha256', $secret_iv), 0, 16);
        if ($action == 'encrypt'):
            $output = base64_encode(openssl_encrypt($string, $encrypt_method, $key, 0, $iv));
        elseif ($action == 'decrypt'):
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        endif;
        return $output;
    }

    public function sendNotification($users = [], $heading = '', $content = '', $reflink = '', $sentfrom = null) {
        if (!$users):
            return false;
        endif;
        foreach ($users as $user):
            $notification = new \AppEntity\AppNotifications();
            $notification->setContent($content)
                    ->setCreated(new \DateTime())
                    ->setReflink($reflink)
                    ->setHeading($heading)
                    ->setSentfrom($sentfrom)
                    ->setUser($user);
            $this->em->persist($notification);
        endforeach;

        return $this->em->flush();
    }

    public function registerAccount($_data) {
        if (!$_data['name'] || !$_data['email'] || !$_data['phone'] || !$_data['password']):
            return ['code' => 201, 'msg' => $this->translator->translate('Please enter all required fields')];
        endif;

        $_data['phone'] = trim($_data['phone']);
        $referralCode = trim($_data['referralCode'] ?? '');
        $checkPhone = (int) $this->em->getRepository(\AppEntity\AppCustomers::class)->createQueryBuilder('a')
                        ->select('count(a.id)')
                        ->where('a.phone=:phone')
                        ->setParameter('phone', $_data['phone'])
                        ->setMaxResults(1)->getQuery()->getSingleScalarResult();
        if ($checkPhone > 0):
            return ['code' => 201, 'msg' => $this->translator->translate('The phone number has been used. Please use other one')];
        endif;
        $_data['name'] = trim($_data['name']);
        if ($name = mb_strtoupper($_data['name'])):
            $_data['name'] = $name;
        endif;
        $_data['email'] = trim($_data['email']);
        $checkEmail = (int) $this->em->getRepository(\AppEntity\AppCustomers::class)->createQueryBuilder('a')
                        ->select('count(a.id)')
                        ->where('a.email=:email')
                        ->setParameter('email', $_data['email'])
                        ->setMaxResults(1)->getQuery()->getSingleScalarResult();
        if ($checkEmail > 0):
            return ['code' => 201, 'msg' => sprintf($this->translator->translate('The email %s has been registed. Please use another one'),'<b class="text-red-500">'.$_data['email'].'</b>')];
        endif;
        $_data['city'] = $this->em->getRepository(\AppEntity\AppLocationCity::class)->find((int)$_data['city']);
        $_data['username'] = $_data['email'];
        if (isset($_data['repassword'])):
            if ($_data['password'] != $_data['repassword']):
                return ['code' => 201, 'msg' => $this->translator->translate('Your password and repassword do not match')];
            endif;
        endif;

        $_data['password'] = password_hash($_data['password'], PASSWORD_DEFAULT, ['cost' => 12]);

        $_data['created'] = new \DateTime();
        if ($referralCode):
            $qb = $this->em->getRepository(\AppEntity\AppCustomers::class)->createQueryBuilder('a');
            $referralUser = $qb->where('(a.phone=:referralCode or a.code=:referralCode) and a.state=1')
                    ->setParameter('referralCode', $referralCode)
                    ->setMaxResults(1)
                    ->getQuery()
                    ->getOneOrNullResult();
            if ($referralUser):
                $_data['referralBy'] = $referralUser;
                $referralTree = $referralUser->referralTree;
                if ($referralTree):
                    $_referralTree = explode('_', trim($referralTree, '_'));
                else:
                    $_referralTree = [];
                endif;
                $_referralTree[] = $referralUser->id;
                $nearestReferralTree = array_slice($_referralTree, -3);
                $_data['nearestReferralTree'] = '_' . implode('_', $nearestReferralTree) . '_';
                $_data['referralTree'] = '_' . implode('_', $_referralTree) . '_';

            endif;
        endif;
        unset($_data['avatar']);
        $current_user = new \AppEntity\AppCustomers();
        foreach ($_data as $key => $value):
            $field = 'set' . ucfirst($key);
            if (method_exists($current_user, $field)):
                $current_user->$field($value);
            endif;
        endforeach;
        $this->em->persist($current_user);
        $this->flush();
        $id = $current_user->getId();
        $this->getOrCreateDefaultWallet($current_user);
        $current_user->setCode($this->hash($id));
        $this->em->persist($current_user);
        $this->flush();
        $this->upload($current_user, ['avatar' => [300, 300]]);
        return ['code' => 200, 'msg' => $this->translator->translate('Register success'), 'user' => $current_user];
    }

    public function getOrCreateDefaultWallet(\AppEntity\AppCustomers $owner, string $currency = 'point') {
        $id = $owner->id;
        $wallet = $this->em->getRepository(\AppEntity\AppWallet::class)->findOneBy(['currency' => $currency, 'owner' => $id]);
        if (!$wallet):
            $wallet = new \AppEntity\AppWallet();
            $wallet->setBalance(0);
            $code = $this->generatorToken($currency . '_' . $id);
            $wallet->setCode($code);
            $wallet->setCurrency($currency);
            $wallet->setOwner($owner);
            $this->em->persist($wallet);
            $this->flush();
        endif;
        return $wallet;
    }

    public function updateBalanceWallet(\AppEntity\AppWallet $wallet, \AppEntity\AppWalletTransaction $lastTransaction = null) {
        $total = $this->em->getRepository(\AppEntity\AppWalletTransaction::class)->createQueryBuilder('a')
                ->select('SUM(a.amount) totalAmount, a.type')
                ->where('a.status=1')
                ->andWhere('a.wallet = ' . $wallet->id)
                ->groupBy('a.type')
                ->getQuery()
                ->getResult();

        if ($total):
            $balance = 0;
            foreach ($total as $t):
                if (in_array($t['type'], ['payment', 'withdraw','philanthropize'])):
                    $balance -= (float) $t['totalAmount'];
                elseif (in_array($t['type'], ['deposit'])):
                    $balance += (float) $t['totalAmount'];
                endif;
            endforeach;
        else:
            $balance = 0;
        endif;
        $lastStatus = ($lastTransaction) ? $lastTransaction->status : null;
        if ($balance < 0):
            if ($lastStatus == 1):
                $lastTransaction->setStatus(0);
                $this->em->persist($lastTransaction);
                $this->flush();

            endif;
            return ['status' => 'fail', 'msg' => 'Có giao dịch không được phép, vui lòng kiểm tra lại'];
        endif;

        $wallet->setBalance($balance);
        $this->em->persist($wallet);
        $this->flush();
        return ['status' => 'success', 'msg' => 'Thành công'];
    }
}
