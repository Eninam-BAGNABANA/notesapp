<?PHP //include ("front/menu/main.php"); ?>

<?PHP // PAGE TOP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> phead();
//$e-> pbody("one.jpg");
include ($site."/front/menu/main.php");
?>


<?php    //CLASSES DECLARATION
//include ("model/admin/mrelation.php");     $a=new mrelation();

?> 


<?php //*************************************  ?>
<TABLE WIDTH="100%" ><TR>

<td valign="top">
    <?php // PAGE LEFT 
		if(isset($_GET['menu'])) {include "front/menu/".($_GET['menu'].'.php');} 
		//include ("front/menu/default-left.php");
	?>
</td>

<TD valign="top">
<?php // PAGE MIDDLE 
if(isset($_GET['fdoc'])) {include($site.$_GET['fdoc'].'.php');} // SITE DOC 
if(isset($_GET['doc']))  {include($_GET['doc'].'.php');} // SUBDIRECTORY DOC  
if(isset($_GET['body'])) {include("front/body/".$_GET['body'].'.php');} //else include ("/view/body/default.php"); 
if(isset($_GET['txt'])) {echo "<pre>" . htmlspecialchars(file_get_contents($_GET['txt'].'.dav')) . "</pre>";}
if(isset($_GET['txt'])) {echo "<pre>" . htmlspecialchars(file_get_contents($dbdata.$_GET['txt'].'.dav')) . "</pre>";}
?>
</TD>

<TD valign="top">
<?php // PAGE RIGHT 
include ("front/menu/r_def.php");
?>
</TD>

</TR></TABLE>


<?php //*************************************  ?>
<?php // PAGE BOTTOM ?>
<TABLE WIDTH="100%" align="center" ><TR><TD></TD></TR></TABLE>

<?PHP $e-> ptail(); ?>