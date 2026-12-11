<?PHP
include ("/xampp/htdocs/web/ROOT/model/site-vars.php");
include ($fsroot."model/class-page.php");
$e=new page();
$e-> top();
$e-> top2("security.jpg");
include ($fsroot."view/menu/menu-learning.php");
?>

<TABLE WIDTH="100%" >
<TR>
<TD valign="top" >
<?PHP include ("chapters.php") ?>
</TD>
<TD valign="top">
<font size="5">
<?PHP 

if(isset($_GET['page']))
{include($_GET['page'].'.php');}
else
//include ($fsroot."view/page/page-home.php"); 
 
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
