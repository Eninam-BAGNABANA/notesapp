<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> phead();
$e-> pbody2("cisco.gif","Cisco Certified Network Associate Implementing and Administering Cisco Solutions (CCNA)");
include ("view/menu/menu-principal.php");
?>

<TABLE WIDTH="100%" >
<TR>
<TD valign="top" > <?PHP //PAGE LEFT ?>
<?PHP 	if(isset($_GET['menu'])) {include "view/menu/".($_GET['menu'].'.php');} ?>
</TD>
<TD valign="top">
<font size="4">
<?PHP 

if(isset($_GET['body'])) {include("view/body/".$_GET['body'].'.php');} 
if(isset($_GET['exo'])) {include("exo/".$_GET['exo'].'.php'); }
if(isset($_GET['qcm'])) {include("certif/".$_GET['qcm'].'.php'); }
if(isset($_GET['quizz'])) {include("quizz/".$_GET['quizz'].'.php'); }
if(isset($_GET['chap'])) {include("chap/".$_GET['chap'].'.php');} 
if(isset($_GET['exam'])) {include("exam-labs/".$_GET['exam'].'.php'); }
if(isset($_GET['dev']))  {include("devoir/".$_GET['dev'].'.php'); }
if(isset($_GET['ddm']))  {include("DDM/".$_GET['ddm'].'.php'); }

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
<?PHP $e-> ptail();  ?>