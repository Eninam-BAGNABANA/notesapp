<?PHP // PAGE TOP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> phead();
?>

<!-- PAGE TOP -->
<?php  include ("front/page/home.top.php");  ?>



<TABLE WIDTH="100%" ><TR>
	<td WIDTH="0%"valign="top">
		<?php  //include ("front/body/description.php");  ?>
	</td>

<td valign="top">
<?php //*************************************  ?>
<TABLE WIDTH="100%" ><TR>

<td valign="top" width="20%">
    <?php // PAGE LEFT 
		if(isset($_GET['menu'])) {include "front/menu/".($_GET['menu'].'.php');} 
		include ("front/menu/skills.php");
	?>
</td>

<TD valign="top">
<?php // PAGE MIDDLE 
if(isset($_GET['fdoc'])) {include($site.$_GET['fdoc'].'.php');} // SITE DOC 
if(isset($_GET['doc']))  {include($_GET['doc'].'.php');} // SUBDIRECTORY DOC  
if(isset($_GET['body'])) {include("front/body/".$_GET['body'].'.php');} else include ("front/body/Home.php"); 
if(isset($_GET['txt'])) {echo "<pre>" . htmlspecialchars(file_get_contents($_GET['txt'].'.dav')) . "</pre>";}
if(isset($_GET['txt'])) {echo "<pre>" . htmlspecialchars(file_get_contents($dbdata.$_GET['txt'].'.dav')) . "</pre>";}
?>
</TD>

<TD valign="top">
<?php // PAGE RIGHT 
//include ("front/menu/r_def.php");
?>
</TD>

</TR></TABLE>

</td>
</TR></TABLE>


<?php //*************************************  ?>
<?php // PAGE BOTTOM ?>
<TABLE WIDTH="100%" align="center" ><TR><TD></TD></TR></TABLE>

<?PHP $e-> ptail(); ?>