<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> phead();
$e-> pbody2("redhat.png","Red Hat Enterprise Linux");
include ("view/menu/menu-principal.php");
?>

<TABLE WIDTH="100%" >
<TR>
<TD valign="top">
<?PHP // LEFT MENU ?>
<?PHP if(isset($_GET['menu'])) {include "view/menu/".($_GET['menu'].'.php');} ?>
</TD>
<TD valign="top">
<font size="4">



<?PHP // PAGE BODY
if(isset($_GET['fdoc'])) {include($site.$_GET['fdoc'].'.php');} // SITE DOC 
if(isset($_GET['doc']))  {include($_GET['doc'].'.php');} // SUBDIRECTORY DOC  
if(isset($_GET['bodymenu'])) {include "view/menu/".($_GET['bodymenu'].'.php');}
//if(isset($_GET['chap'])) {include("chap/".$_GET['chap'].'.php');} 

if(isset($_GET['chap'])) {echo '<iframe src="chap/'.$_GET['chap'].'.php" width="100%" height="600" style="border: 0;"></iframe>';} 


if(isset($_GET['exo']))  {include("exo/".$_GET['exo'].'.php'); }
if(isset($_GET['qcm']))  {include("DCM/".$_GET['qcm'].'.php'); }
if(isset($_GET['dev']))  {include("exam/".$_GET['dev'].'.php'); }
if(isset($_GET['exam'])) {include("exam-labs/".$_GET['exam'].'.php'); }
if(isset($_GET['body'])) {include("view/body/".$_GET['body'].'.php');}
if(isset($_GET['wksp'])) {include("Workshop/".$_GET['wksp'].'.php');}
if(isset($_GET['txt'])) {echo "<pre>" . htmlspecialchars(file_get_contents($dbdata.$_GET['txt'].'.dav')) . "</pre>";}
?>



</font>
</TD>

<TD valign="top" >
<?PHP // RIGHT MENU ?>
<?PHP if(isset($_GET['rmenu'])) {include "view/menu/".($_GET['rmenu'].'.php');} ?>
</TD>


</TR>


</TABLE>
<?PHP $e-> ptail();?>