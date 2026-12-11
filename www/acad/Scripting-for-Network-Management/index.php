<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/model/vars-site.php");   //FILES HEADERS
include ($site."/model/class-page.php");
$e=new page();
$e-> phead();
$e-> pbody2("network.jpg","NET 384 Administration Réseaux & Scripting");
include ("view/menu/menu-principal.php");
?>

<TABLE WIDTH="100%" >
<TR>
<TD valign="top" >
<?PHP if(isset($_GET['menu'])) {include "view/menu/".($_GET['menu'].'.php');} ?>
</TD>
<TD valign="top">
<font size="5">
<?PHP 

if(isset($_GET['page']))
{include($_GET['page'].'.php');}
else
	
 if(isset($_GET['doc'])) {include($site.$_GET['doc'].'.php');} 
if(isset($_GET['chap'])) {include("chap/".$_GET['chap'].'.php');} 
if(isset($_GET['exo']))  {include("exo/".$_GET['exo'].'.php'); }
if(isset($_GET['dev']))  {include("devoir/".$_GET['dev'].'.php'); }
if(isset($_GET['exam'])) {include("exam/".$_GET['exam'].'.php'); }
 ?>
</font>
</TD>
<TD></TD>
<TD><TABLE WIDTH="20%" align="center" >
<TR><TD></TD></TR>
</TABLE></TD>
</TR></TABLE>


<?PHP $e-> ptail();?>
