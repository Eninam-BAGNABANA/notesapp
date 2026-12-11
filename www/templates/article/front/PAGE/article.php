<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/article.php");
$e=new Article("Article Theme");
$e-> phead();
$e-> article_page_top();
//$e-> pbody2("default.png","Article Theme");
include ("front/menu/main.php");
include("front/body/Initial.php");
?>

<TABLE WIDTH="100%" >
<TR>
<TD valign="top" >
<?PHP // LEFT MENU ?>
<?PHP //if(isset($_GET['menu'])) {include "front/menu/".($_GET['menu'].'.php');} ?>
</TD>
<TD valign="top">
<font size="4">
<?PHP // PAGE BODY
//if(isset($_GET['fdoc'])) {include($site.$_GET['fdoc'].'.php');} // SITE DOC 
//if(isset($_GET['doc']))  {include($_GET['doc'].'.php');} // SUBDIRECTORY DOC  
//if(isset($_GET['chap'])) {include("chap/".$_GET['chap'].'.php');} 
//if(isset($_GET['exo']))  {include("exo/".$_GET['exo'].'.php'); }
//if(isset($_GET['qcm']))  {include("DCM/".$_GET['qcm'].'.php'); }
//if(isset($_GET['dev']))  {include("exam/".$_GET['dev'].'.php'); }
//if(isset($_GET['exam'])) {include("exam-labs/".$_GET['exam'].'.php'); }
//if(isset($_GET['body'])) {include("view/body/".$_GET['body'].'.php');}

?>
</font>
</TD>
</TR>

</TABLE>
<?PHP $e-> ptail();?>