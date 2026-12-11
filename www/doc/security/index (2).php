<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/mod/vars-site.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> phead();
$e-> pbody2("security.jpg","Security Fundamentals");
include ("view/menu/menu-principal.php");
?>

<TABLE WIDTH="100%" >
<TR>
<TD valign="top" >
<?PHP // LEFT MENU ?>
<?PHP if(isset($_GET['menu'])) {include "view/menu/".($_GET['menu'].'.php');} ?>
</TD>
<TD valign="top">
<font size="4">
<?PHP 
if(isset($_GET['fdoc'])) {include($site.$_GET['fdoc'].'.php');} // SITE DOC 
if(isset($_GET['doc']))  {include($_GET['doc'].'.php');} // SUBDIRECTORY DOC  
if(isset($_GET['chap'])) {include("chap/".$_GET['chap'].'.php');} 
if(isset($_GET['exo']))  {include("exo/".$_GET['exo'].'.php'); }
if(isset($_GET['qcm']))  {include("DCM/".$_GET['qcm'].'.php'); }
if(isset($_GET['dev']))  {include("exam/".$_GET['dev'].'.php'); }
if(isset($_GET['exam'])) {include("exam-labs/".$_GET['exam'].'.php'); }
if(isset($_GET['body'])) {include("view/body/".$_GET['body'].'.php');}

 ?>
</font>
</TD>
<TD></TD>
<TD><TABLE WIDTH="20%" align="center" >
<TR>
	<TD>
		<?PHP //include ("view/page/bottom.php"); ?>
	</TD>
</TR>
</TABLE></TD>
</TR>

</TABLE>
<?PHP $e-> ptail();?>