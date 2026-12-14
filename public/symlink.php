

 <?php
//$target =$_SERVER['DOCUMENT_ROOT'].'/storage/app/public';
//$link = $_SERVER['DOCUMENT_ROOT'].'/public/storage';
//symlink($target, $link);
//echo "Done";


$target =$_SERVER['DOCUMENT_ROOT'].'/demo/pos/storage/app/public';
$link = $_SERVER['DOCUMENT_ROOT'].'/demo/pos/public/storage';
symlink($target, $link);
echo "Done";
?> 