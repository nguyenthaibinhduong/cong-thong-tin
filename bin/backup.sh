#!/bin/bash bash
#cd /home/admin/backupdb/
#mysql -u da_admin -pMinara@2018 -e 'show databases;'
hasDBUSER=false
hasDBPASS=false
hasPATH=false
CURDIR=`pwd`
NORMAL="\\033[0;39m"
VERT="\\033[1;32m"
ROUGE="\\033[1;31m"
BLUE="\\033[1;34m"
ORANGE="\\033[1;33m"
options=':u:p:h:path'
usage () { 
        echo "Auto backup database mysql"
        echo "Syntax: scriptTemplate [-u|p|path], -h to view help"
        echo "options:"
        echo -e "$BLUE u     DBUSER. $NORMAL"
        echo -e "$ROUGE p     DBPASSWORD. $NORMAL"
        echo -e "$ORANGE path  PATH to save backup file. $NORMAL"
 }
while getopts $options opt; do
  case ${opt} in
    u ) # process option h
        hasDBUSER=true
        DBUSER=${OPTARG}
      ;;
    p ) # process option t
        hasDBPASS=true
        DBPASS=${OPTARG}
      ;;
    path ) # process option t
        hasPATH=true
        CURDIR=${OPTARG}
      ;;
    h ) 
        usage
      ;;
     \? ) echo "Unknown option: -$OPTARG" >&2; usage;exit 1;;
     :  ) echo -e "$ROUGE Missing option argument for -$OPTARG $NORMAL" >&2;usage; exit 1;;
     *  ) echo -e "$ROUGE Unimplemented option: -$OPTARG $NORMAL" >&2; usage;exit 1;;
  esac
done
shift $((OPTIND - 1))

#if (($# == 0))
#then
#    echo "No positional arguments specified"
#fi

if  ! $hasDBUSER; 
    
then
    echo -e "$ROUGE -u $hasDBUSER must be included $NORMAL" >&2
    exit;
else
    if ! $hasDBPASS
    then
       echo -e "$ROUGE -p must be included $NORMAL" >&2
       exit;
    fi
fi
#set database user
#DBUSER=sachainchi
#set database user
#DBPASS=KAzN3cJcrmX3IJFk
#set date string for file name
DATESTR=`date +"%Y-%m-%d"`
#set backup path
BACKUPPATH=$CURDIR/data/backup/$DATESTR

# delete old backup
LASWEEKDATE=`(date -d '- 7 day' "+ %Y-%m-%d")`
OLDPATH=$CURDIR/data/backup/$LASWEEKDATE
rm -Rf $OLDPATH
mkdir -p $BACKUPPATH
#set file extension
EXT=.sql.gz

#Get datanase list from MySQL server
echo "Geting list of databases from MySQL server"
databases=(  `echo "SHOW DATABASES;" | mysql -u $DBUSER -p$DBPASS` )

#set databses to be excluded
excludedDatabases=( Database performance_schema information_schema mysql test  )

#set start date
STARTDATE=$(date)

echo "########################## Start Database Backup ##########################"

echo $STARTDATE": Starting database backups, trying to backup all databases"

#checks if the datavase is in excluded list. database name is passed as first param
#EXAMPLE
#  isExCludedDb=$(isExDb <database_name>)
function isExDb()
{
    local isXdb="false"
    for exdb in "${excludedDatabases[@]}"
    do
        if [ "$1" == "${exdb}" ]; then
            isXdb="true"
            break
        fi
    done

    echo "$isXdb"
}

#Loop through all databases
for db in "${databases[@]}"
do
    #check if the database in excluded database list
    if [ $(isExDb "$db") == "true" ]; then

        #do not backup if the database is in excluded list
        echo $(date)': Excluded database: '$db

    else
        #back up database
        echo -e "$ORANGE $(date)': Backing up database: '$db $ROUGE"

        #generate backup file path
        newbackuppath=$BACKUPPATH/$db$EXT

        #backup database
        mysqldump -u$DBUSER -p$DBPASS  --opt --routines --triggers --quick  $db | gzip > $newbackuppath
        echo -e "$NORMAL"
        #check if database backup succeeded or failed
        if [ "${PIPESTATUS[0]}" -ne "0" ];  then

            #if database backup failed, delete the file created during backup attempt
            echo 'Failed to backup, database: '$db
            #check and delete file if exist
            if [ -f $newbackuppath ]; then
                rm -f $newbackuppath
                echo $(date)': Removed failed backup file'$newbackuppath

                #create simple errorlog file to indicate database backup failed
                errLogPath=$newbackuppath".error.log"
                echo $(date)': Failed to create database backup, something went wrong in mysqldump' > $errLogPath
            fi

        else

            #show success message, if backup succeeded.
            echo -e "$VERT $(date)': Backup successfull, database: '$db' path: '$newbackuppath $NORMAL"

        fi
    fi
done

echo -e "$BLUE $(date) : Database backup finished, started at: $STARTDATE $NORMAL"
echo "--------------------------End--------------------------"
exit;
