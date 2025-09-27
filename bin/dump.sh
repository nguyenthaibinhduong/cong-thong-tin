#!/bin/bash
PHPPATH="php"
os=${OSTYPE//[0-9.-]*/}
if [[ "$os" == 'darwin' ]]; then
   platform='mac'
   PHPPATH="php"
elif [[ "$os" == 'msys' ]]; then
   platform='window'
elif [[ "$os" == 'linux' ]]; then
   platform='linux'
   PHPPATH='/usr/local/php83/bin/php'
fi
#composer dump-autoload
if [ -f composer.phar ]
    then
        $PHPPATH composer.phar config --global discard-changes true
        $PHPPATH composer.phar dump-autoload
    else
        if [ HASCURL == 1 ]
            then
                curl -sS https://getcomposer.org/installer | php
            else
                $PHPPATH -d memory_limit=-1 -r "eval('?>'.file_get_contents('https://getcomposer.org/installer'));"
        fi
        $PHPPATH composer.phar dump-autoload
fi

