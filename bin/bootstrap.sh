#!/bin/bash
platform='unknown'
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

NORMAL="\\033[0;39m"
VERT="\\033[1;32m"
ROUGE="\\033[1;31m"
BLUE="\\033[1;34m"
ORANGE="\\033[1;33m"
echo -e "$ROUGE You are using $platform $NORMAL"
echo -e "$ROUGE phppath: $PHPPATH $NORMAL"
ESC_SEQ="\x1b["
COL_RESET=$ESC_SEQ"39;49;00m"
COL_RED=$ESC_SEQ"31;01m"
COL_GREEN=$ESC_SEQ"32;01m"
COL_YELLOW=$ESC_SEQ"33;01m"
COL_BLUE=$ESC_SEQ"34;01m"
COL_MAGENTA=$ESC_SEQ"35;01m"
COL_CYAN=$ESC_SEQ"36;01m"

# Linux bin paths, change this if it can not be autodetected via which command
	
if [[ "$platform" != 'window' ]]; then
	BIN="/usr/bin"
	CP="$($BIN/which cp)"
	SSH="$($BIN/which ssh)"
	CD="$($BIN/which cd)"
	GIT="$($BIN/which git)"
	ECHO="$($BIN/which echo)"
	LN="$($BIN/which ln)"
	MV="$($BIN/which mv)"
	RM="$($BIN/which rm)"
	NGINX="/etc/init.d/nginx"
	MKDIR="$($BIN/which mkdir)"
	MYSQL="$($BIN/which mysql)"
	MYSQLDUMP="$($BIN/which mysqldump)"
	CHOWN="$($BIN/which chown)"
	CHMOD="$($BIN/which chmod)"
	GZIP="$($BIN/which gzip)"
	FIND="$($BIN/which find)"
	TOUCH="$($BIN/which touch)"
else	
	CP="cp"
	SSH="ssh"
	CD="cd"
	GIT="git"
	ECHO="echo"
	LN="ln"
	MV="mv"
	RM="rm"
	NGINX="/etc/init.d/nginx"
	MKDIR="mkdir"
	MYSQL="mysql"
	MYSQLDUMP="mysqldump"
	#no support
	CHOWN="chown"
	CHMOD="chmod"
	GZIP="gzip"
	TOUCH="touch"
	#end no support
	FIND="find"	
fi

### directory and file modes for cron and mirror files
FDMODE=0777
CDMODE=0700
CFMODE=600
MDMODE=0755
MFMODE=644

### 
## SOURCE="${BASH_SOURCE[0]}"
## while [ -h "$SOURCE" ]; do # resolve $SOURCE until the file is no longer a symlink
##   DIR="$( cd -P "$( dirname "$SOURCE" )" && pwd )"
##   SOURCE="$(readlink "$SOURCE")"
##   [[ $SOURCE != /* ]] && SOURCE="$DIR/$SOURCE" # if $SOURCE was a relative symlink, we need to resolve it relative to the path where the symlink file was located
## done
## DIR="$( cd -P "$( dirname "$SOURCE" )" && pwd )"
## cd $DIR
## SCRIPT_PATH=`pwd -P` # return wrong path if you are calling this script with wrong location
SCRIPT_PATH="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )" # return /path/bin
echo -e "$VERT--> Booting now ... $NORMAL"
echo -e "$VERT--> Your path: $SCRIPT_PATH $NORMAL"

# Usage info
show_help() {
cat << EOF
Usage: ${0##*/} [-hv] [-e APPLICATION_ENV] [development]...
    -h or --help         display this help and exit
    -e or --env APPLICATION_ENV
    -v or --verbose      verbose mode. Can be used multiple times for increased
                verbosity.
EOF
}
die() {
    printf '%s\n' "$1" >&2
    exit 1
}

# Initialize all the option variables.
# This ensures we are not contaminated by variables from the environment.
verbose=0
while :; do
    case $1 in
        -e|--env)
            if [ -z "$2" ]
                then
                    show_help
                    die 'ERROR: please specify "--e" enviroment.'
            fi
            APPLICATION_ENV="$2"
			if [[ "$2" == 'd' ]]; then
				APPLICATION_ENV="development"		
			fi	
			if [[ "$2" == 'p' ]]; then
				APPLICATION_ENV="production"		
			fi	
            shift
            break
            ;;
        -h|-\?|--help)
            show_help    # Display a usage synopsis.
            exit
            ;;
        -v|--verbose)
            verbose=$((verbose + 1))  # Each -v adds 1 to verbosity.
            ;;
        --)              # End of all options.
            shift
            break
            ;;
        -?*)
            printf 'WARN: Unknown option (ignored): %s\n' "$1" >&2
            ;;
        *)               # Default case: No more options, so break out of the loop.
            show_help    # Display a usage synopsis.
            die 'ERROR: "--env" requires a non-empty option argument.'
    esac
    shift
done

export APPLICATION_ENV="${APPLICATION_ENV}";

echo -e "$VERT--> You are uing APPLICATION_ENV: $APPLICATION_ENV $NORMAL"

## try if CMDS exist
command -v $PHPPATH > /dev/null || { echo "php command not found."; exit 1; }
HASCURL=1;
command -v curl > /dev/null || HASCURL=0;
if [ -z "$1" ]
    then
        DEVMODE=$1;
    else
        DEVMODE="--no-dev";
fi

### settings / options
PHPCOPTS="-d memory_limit=-1"

if [[ "$platform" != 'window' ]]; then
	$RM -Rf $SCRIPT_PATH/../data/cache
	$RM -Rf $SCRIPT_PATH/../data/config
	$RM -Rf $SCRIPT_PATH/../data/tmp
	## $RM -Rf $SCRIPT_PATH/../data/logs
	$RM -Rf $SCRIPT_PATH/../data/DoctrineModule
	$RM -Rf $SCRIPT_PATH/../data/DoctrineORMModule
	$RM -Rf $SCRIPT_PATH/../data/DoctrineMongoODMModule
else 
	$RM -rf $SCRIPT_PATH/../data/cache
	$RM -rf $SCRIPT_PATH/../data/config
	$RM -rf $SCRIPT_PATH/../data/tmp
	## $RM -Rf $SCRIPT_PATH/../data/logs
	$RM -rf $SCRIPT_PATH/../data/DoctrineModule
	$RM -rf $SCRIPT_PATH/../data/DoctrineORMModule
	$RM -rf $SCRIPT_PATH/../data/DoctrineMongoODMModule
fi

# do not delete upload files
## [ ! -d "$SCRIPT_PATH/../public/uploads/media"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../public/uploads/media && touch $SCRIPT_PATH/../public/uploads/media/index.html

## [ ! -d "$SCRIPT_PATH/../public/themes/webapp/data/captcha"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../public/themes/webapp/data/captcha && touch $SCRIPT_PATH/../public/themes/webapp/data/captcha/index.html
## [ ! -d "$SCRIPT_PATH/../public/themes/webapp/data/pdf"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../public/themes/webapp/data/pdf && touch $SCRIPT_PATH/../public/themes/webapp/data/pdf/index.html
if [[ "$platform" != 'window' ]]; then
[ ! -d "$SCRIPT_PATH/../data/cache"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/cache && touch $SCRIPT_PATH/../data/cache/index.html
[ ! -d "$SCRIPT_PATH/../data/config"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/config && touch $SCRIPT_PATH/../data/config/index.html
[ ! -d "$SCRIPT_PATH/../data/tmp"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/tmp && touch $SCRIPT_PATH/../data/tmp/index.html
[ ! -d "$SCRIPT_PATH/../data/logs"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/logs && touch $SCRIPT_PATH/../data/logs/index.html
[ ! -d "$SCRIPT_PATH/../data/backups"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/backups && touch $SCRIPT_PATH/../data/backups/index.html
[ ! -d "$SCRIPT_PATH/../public/filemanager/userfiles"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../public/filemanager/userfiles && touch $SCRIPT_PATH/../public/filemanager/userfiles/index.html
[ ! -d "$SCRIPT_PATH/../public/filemanager/userfiles/captcha"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../public/filemanager/userfiles/captcha && touch $SCRIPT_PATH/../public/filemanager/userfiles/captcha/index.html
[ ! -d "$SCRIPT_PATH/../public/filemanager/log"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../public/filemanager/log && touch $SCRIPT_PATH/../public/filemanager/log/index.html
[ ! -d "$SCRIPT_PATH/../data/DoctrineModule"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/DoctrineModule && touch $SCRIPT_PATH/../data/DoctrineModule/index.html
[ ! -d "$SCRIPT_PATH/../data/DoctrineORMModule"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/DoctrineORMModule && touch $SCRIPT_PATH/../data/DoctrineORMModule/index.html
[ ! -d "$SCRIPT_PATH/../data/DoctrineORMModule/Hydrator"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/DoctrineORMModule/Hydrator && touch $SCRIPT_PATH/../data/DoctrineORMModule/Hydrator/index.html
[ ! -d "$SCRIPT_PATH/../data/DoctrineORMModule/Proxy"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/DoctrineORMModule/Proxy && touch $SCRIPT_PATH/../data/DoctrineORMModule/Proxy/index.html
[ ! -d "$SCRIPT_PATH/../data/DoctrineMongoODMModule"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/DoctrineMongoODMModule && touch $SCRIPT_PATH/../data/DoctrineMongoODMModule/index.html
[ ! -d "$SCRIPT_PATH/../data/DoctrineMongoODMModule/Hydrator"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/DoctrineMongoODMModule/Hydrator && touch $SCRIPT_PATH/../data/DoctrineMongoODMModule/Hydrator/index.html
[ ! -d "$SCRIPT_PATH/../data/DoctrineMongoODMModule/Proxy"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../data/DoctrineMongoODMModule/Proxy && touch $SCRIPT_PATH/../data/DoctrineMongoODMModule/Proxy/index.html

[ ! -d "$SCRIPT_PATH/../library/AppEntity"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../library/AppEntity && touch $SCRIPT_PATH/../library/AppEntity/index.html
## [ ! -d "$SCRIPT_PATH/../library/CrmEntity"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../library/CrmEntity && touch $SCRIPT_PATH/../library/CrmEntity/index.html
## [ ! -d "$SCRIPT_PATH/../library/CrawlerEntity"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../library/CrawlerEntity && touch $SCRIPT_PATH/../library/CrawlerEntity/index.html
## [ ! -d "$SCRIPT_PATH/../library/AppDocument"  ] && $MKDIR -m $FDMODE -p $SCRIPT_PATH/../library/AppDocument && touch $SCRIPT_PATH/../library/AppDocument/index.html

	($CD $SCRIPT_PATH && $FIND $SCRIPT_PATH -type d -exec touch {}/index.html \; )
	$CHMOD -Rf 0777 $SCRIPT_PATH/../data/
else
	[ ! -d "$SCRIPT_PATH/../data/cache"  ] && $MKDIR -p $SCRIPT_PATH/../data/cache && touch $SCRIPT_PATH/../data/cache/index.html
	[ ! -d "$SCRIPT_PATH/../data/config"  ] && $MKDIR -p $SCRIPT_PATH/../data/config && touch $SCRIPT_PATH/../data/config/index.html
	[ ! -d "$SCRIPT_PATH/../data/tmp"  ] && $MKDIR -p $SCRIPT_PATH/../data/tmp && touch $SCRIPT_PATH/../data/tmp/index.html
	[ ! -d "$SCRIPT_PATH/../data/logs"  ] && $MKDIR -p $SCRIPT_PATH/../data/logs && touch $SCRIPT_PATH/../data/logs/index.html
	[ ! -d "$SCRIPT_PATH/../data/backups"  ] && $MKDIR -p $SCRIPT_PATH/../data/backups && touch $SCRIPT_PATH/../data/backups/index.html
        [ ! -d "$SCRIPT_PATH/../public/filemanager/userfiles"  ] && $MKDIR -p $SCRIPT_PATH/../public/filemanager/userfiles && touch $SCRIPT_PATH/../public/filemanager/userfiles/index.html
        [ ! -d "$SCRIPT_PATH/../public/filemanager/userfiles/captcha"  ] && $MKDIR -p $SCRIPT_PATH/../public/filemanager/userfiles/captcha && touch $SCRIPT_PATH/../public/filemanager/userfiles/captcha/index.html
        [ ! -d "$SCRIPT_PATH/../public/filemanager/log"  ] && $MKDIR -p $SCRIPT_PATH/../public/filemanager/log && touch $SCRIPT_PATH/../public/filemanager/log/index.html
	[ ! -d "$SCRIPT_PATH/../data/DoctrineModule"  ] && $MKDIR -p $SCRIPT_PATH/../data/DoctrineModule && touch $SCRIPT_PATH/../data/DoctrineModule/index.html
	[ ! -d "$SCRIPT_PATH/../data/DoctrineORMModule"  ] && $MKDIR  -p $SCRIPT_PATH/../data/DoctrineORMModule && touch $SCRIPT_PATH/../data/DoctrineORMModule/index.html
	[ ! -d "$SCRIPT_PATH/../data/DoctrineORMModule/Hydrator"  ] && $MKDIR  -p $SCRIPT_PATH/../data/DoctrineORMModule/Hydrator && touch $SCRIPT_PATH/../data/DoctrineORMModule/Hydrator/index.html
	[ ! -d "$SCRIPT_PATH/../data/DoctrineORMModule/Proxy"  ] && $MKDIR  -p $SCRIPT_PATH/../data/DoctrineORMModule/Proxy && touch $SCRIPT_PATH/../data/DoctrineORMModule/Proxy/index.html
	[ ! -d "$SCRIPT_PATH/../data/DoctrineMongoODMModule"  ] && $MKDIR  -p $SCRIPT_PATH/../data/DoctrineMongoODMModule && touch $SCRIPT_PATH/../data/DoctrineMongoODMModule/index.html
	[ ! -d "$SCRIPT_PATH/../data/DoctrineMongoODMModule/Hydrator"  ] && $MKDIR  -p $SCRIPT_PATH/../data/DoctrineMongoODMModule/Hydrator && touch $SCRIPT_PATH/../data/DoctrineMongoODMModule/Hydrator/index.html
	[ ! -d "$SCRIPT_PATH/../data/DoctrineMongoODMModule/Proxy"  ] && $MKDIR  -p $SCRIPT_PATH/../data/DoctrineMongoODMModule/Proxy && touch $SCRIPT_PATH/../data/DoctrineMongoODMModule/Proxy/index.html
fi
echo -e "$BLUE all paths created $NORMAL"
# get last composer
if [ -f composer.phar ]
    then
        $PHPPATH $PHPCOPTS composer.phar config --global discard-changes true
        $PHPPATH $PHPCOPTS composer.phar self-update
    else
        if [ HASCURL == 1 ]
            then
                curl -sS https://getcomposer.org/installer | php
            else
                $PHPPATH $PHPCOPTS -r "eval('?>'.file_get_contents('https://getcomposer.org/installer'));"
        fi
fi

# install or update with composer
if [ -f composer.lock ]
    then
        $PHPPATH $PHPCOPTS composer.phar config --global discard-changes true
        $PHPPATH $PHPCOPTS composer.phar update -o -a;
        ## php $PHPCOPTS composer.phar $DEVMODE update -o -a;
    else
        $PHPPATH $PHPCOPTS composer.phar config --global discard-changes true
        $PHPPATH $PHPCOPTS composer.phar install -o -a;
fi

# install or update front-end library
if [ -f composer.front.json ]
    then
        if [ -f composer.front.lock ]
            then
                COMPOSER=composer.front.json $PHPPATH $PHPCOPTS composer.phar config --global discard-changes true
                COMPOSER=composer.front.json $PHPPATH $PHPCOPTS composer.phar update -o -a;
            else
                COMPOSER=composer.front.json $PHPPATH $PHPCOPTS composer.phar config --global discard-changes true
                COMPOSER=composer.front.json $PHPPATH $PHPCOPTS composer.phar install -o -a;
        fi
fi
