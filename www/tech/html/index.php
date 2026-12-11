<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> phead();
$e-> pbody2("HTML.png","Hypertext Markup Language (HTML)");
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

if(isset($_GET['doc'])) {include($site.$_GET['doc'].'.php');} 
if(isset($_GET['chap'])) {include("chap/".$_GET['chap'].'.php');} 
 
 ?>
</font>
</TD>
<TD></TD>
<TD><TABLE WIDTH="20%" align="center" >
<TR><TD></TD></TR>
</TABLE></TD>
</TR>
