<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> phead();
$e-> pbody3("git.png","");
//include ("view/menu/menu-principal.php");
?>

<TABLE WIDTH="100%" >
<TR>
<TD valign="top" >
<?PHP //include ("chap/chapters.php") ?>
</TD>
<TD valign="top">
<font size="4">
<?PHP 

if(isset($_GET['page'])) {include($site.$_GET['page'].'.php');} 
if(isset($_GET['chap'])) {include("chap/".$_GET['chap'].'.php');} 
if(isset($_GET['exo'])) {include("exo/".$_GET['exo'].'.php'); }
if(isset($_GET['dev']))  {include("devoir/".$_GET['dev'].'.php'); }


include ("init.php")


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

<?PHP $e-> ptail(); ?>
