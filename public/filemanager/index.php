<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý tài liệu</title>
    <link rel="stylesheet" type="text/css" href="js/filemanager-ui/dist/css/filemanager-ui.min.css">
</head>
<body>
    <?php 
    $ext = ($_REQUEST['ext']??'jpg,jpeg,gif,png,svg,txt,pdf,odp,ods,odt,rtf,doc,docx,xls,xlsx,ppt,pptx,csv,ogv,mp4,webm,m4v,ogg,mp3,wav,zip,rar,webp,mov,m4a');
    $query = ['ext='.$ext];
    if($_REQUEST['source']??''):
        $query[] = 'source='.$_REQUEST['source'];
    endif;
    
    ?>
    <div id="filemanager1" class="filemanager"></div>
    <script type="text/javascript" src="js/filemanager-ui/dist/js/filemanager-ui.min.js"></script> 
    <script type="text/javascript">
        $(function() {
            $("#filemanager1").filemanager({
                // Url absolute of file conector,
                url:window.location.origin+'/filemanager/conector.php?<?php echo implode('&', $query)?>',
                languaje: "US",
                upload_max: 100,// cần chỉnh max_file_uploads lên >=100 
                views:'thumbs',
                insertButton:true,
                token:'jashd4a5sd4sa',
                ext: <?php echo json_encode(explode(',', $ext)); ?>
            
            });
        });
    </script>
</body>
</html>
