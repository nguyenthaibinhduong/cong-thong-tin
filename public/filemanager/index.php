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
    <div id="filemanager1" class="filemanager"></div>
    <script type="text/javascript" src="js/filemanager-ui/dist/js/filemanager-ui.min.js"></script> 
    <script type="text/javascript">
        $(function() {
            $("#filemanager1").filemanager({
                // Url absolute of file conector,
                url:window.location.origin+'/filemanager/conector.php',
                languaje: "US",
                upload_max: 100,// cần chỉnh max_file_uploads lên >=100 
                views:'thumbs',
                insertButton:true,
                token:'jashd4a5sd4sa'
            });
        });
    </script>
</body>
</html>
