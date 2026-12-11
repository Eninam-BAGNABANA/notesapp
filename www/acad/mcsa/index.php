<?PHP
include ("/xampp/htdocs/web/pro/model/vars-site.php"); 
include ($site."/model/class-page.php");
$e=new page();
$e-> phead();
$e-> pbody("windows10.png");
include ($site."/view/menu/menu-learning.php");
?>

<TABLE WIDTH="100%" >
<TR>
<TD valign="top" >
<?PHP include ("chapters.php"); ?>
</TD>
<TD valign="top">
<font size="5">
<?PHP 

if(isset($_GET['page']))
{include($_GET['page'].'.php');}
else
	//{include ("courses/rhcsa/chapters.php");}
 
 ?>
</font>
</TD>
<TD></TD>
<TD><TABLE WIDTH="20%" align="center" >
<TR><TD></TD></TR>
</TABLE></TD>
</TR>
