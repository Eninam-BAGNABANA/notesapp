<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/model/vars-site.php");   //FILES HEADERS
include ($site."/model/class-page.php");
$e=new page();
$e-> phead();
$e-> pbody2("linux.jpg","PROJET N°19 : Mise en place d’une solution de messagerie instantanée et vidéo conférence Skype for Business");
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
if(isset($_GET['exo']))  {include("exo/".$_GET['exo'].'.php'); }
if(isset($_GET['qcm']))  {include("DCM/".$_GET['qcm'].'.php'); }
if(isset($_GET['dev']))  {include("evaluate/".$_GET['dev'].'.php'); }
if(isset($_GET['exam'])) {include("exam-labs/".$_GET['exam'].'.php'); }
?>
</font>
</TD>
<TD></TD>
<TD><TABLE WIDTH="20%" align="center" >
    <TR><TD>  <?PHP //include ("view/page/bottom.php"); ?>	</TD></TR>
    </TABLE>
</TD>
</TR>

</TABLE>
