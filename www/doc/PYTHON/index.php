<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> phead();
$e-> pbody("cisco.gif");
include ($site."/view/menu/menu-learning.php");
?>

<TABLE WIDTH="100%" >
<TR>
<TD valign="top" >
<?PHP include ("chap/chapters.php") ?>
</TD>
<TD valign="top">
<font size="5">
<?PHP 

if(isset($_GET['page'])) {include($_GET['page'].'.php');} //else {include ("view/page/page-home.php"); }
if(isset($_GET['chap'])) {include("chap/".$_GET['chap'].'.php');} //else {include ("view/page/page-home.php"); }
if(isset($_GET['exo'])) {include("exo/".$_GET['exo'].'.php'); } //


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

