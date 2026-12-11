<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> guide_phead("Comment déployer votre application avec docker sur AWS ? ");
?>

<hr><?php  include ("doc/deploy.php");  ?>



<?PHP $e-> ptail(); ?>