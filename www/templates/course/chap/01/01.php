<?PHP include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php"); 
include ($site."/class/chap.php");
$e=new chap();
$e-> phead();
?>


<h1>System Installation</h1>

<font size="4">
<hr><?php  include ($dbrh."installation/install.php");  ?>
<hr><?php  include ($dbrh."installation/Physical-Hardware.php");  ?>
<hr><?php  include ($dbrh."installation/License.php");  ?>
<hr><?php  include ($dbrh."installation/Systeminfo.php");  ?>

</font>