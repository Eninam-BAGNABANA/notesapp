<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> guide_phead("Configure une redirection de http vers https");
?>

<hr><?php  include ("doc/redirection.php");  ?>



<?PHP $e-> ptail(); ?>