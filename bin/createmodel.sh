#!/bin/bash bash

CURDIR=`pwd`
NORMAL="\\033[0;39m"
VERT="\\033[1;32m"
ROUGE="\\033[1;31m"
BLUE="\\033[1;34m"
ORANGE="\\033[1;33m"
options=':t:h'
hasTABLENAME=false
TABLENAME=''
usage () { 
        echo "Create Model - Doctrine entity"
        echo "Syntax: scriptTemplate [-t], -h to view help"
        echo "options:"
        echo -e "$ROUGE t : tabletname. $NORMAL"
 }
while getopts $options opt; do
  case ${opt} in
    t ) # process option h
        hasTABLENAME=true
        TABLENAME=${OPTARG}
      ;;
    table ) # process option t
        hasTABLENAME=true
        TABLENAME=${OPTARG}
      ;;
    h ) 
        usage
        exit;
      ;;
     \? ) echo "Unknown option: -$OPTARG" >&2; usage;exit 1;;
     :  ) echo -e "$ROUGE Missing option argument for -$OPTARG $NORMAL" >&2;usage; exit 1;;
     *  ) echo -e "$ROUGE Unimplemented option: -$OPTARG $NORMAL" >&2; usage;exit 1;;
  esac
done
shift $((OPTIND - 1))


if  ! $hasTABLENAME; 
    
then
    echo -e "$ROUGE -t $hasTABLENAME must be included $NORMAL" >&2
    exit;
fi
ID='$id'
data=${TABLENAME//[[:blank:]]/}
tabletnameformatted=''
IFS='_' read -ra ADDR <<< "$data"
for i in "${ADDR[@]}"; do
  tabletnameformatted+=$(echo $i | awk '{print toupper(substr($0,0,1))tolower(substr($0,2))}')
done
echo $tabletnameformatted
echo -e "$BLUE Creating table -$TABLENAME . Please wait.... $NORMAL"
#cat <<EOF >$CURDIR/data.txt
cat > $CURDIR/library/AppEntity/$tabletnameformatted.php << EOF
<?php
namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;

/**
 * $tabletnameformatted
 *
 * @ORM\Table(name="$TABLENAME")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="$TABLENAME")
 */
class $tabletnameformatted {

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $ID;
}
EOF
echo -e "$BLUE done $NORMAL"
exit;
