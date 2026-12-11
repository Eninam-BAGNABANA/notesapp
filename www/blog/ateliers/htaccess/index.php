<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> guide_phead("Sécurise ton espace web admin ou privé avec htaccess");
?>

<hr><?php  include ("doc/config.php");  ?>



<?PHP $e-> ptail(); ?>