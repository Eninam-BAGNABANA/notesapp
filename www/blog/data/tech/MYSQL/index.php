<?PHP
include ("/xampp/htdocs/web/ROOT/model/site-vars.php");   //FILES HEADERS
include ($fsroot."model/class-page.php");
$e=new page();
$e-> top();
//$e-> top2("cisco.gif");
include ($fsroot."view/menu/menu-learning.php");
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
