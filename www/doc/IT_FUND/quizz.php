
<?PHP
 include ("/xampp/htdocs/web/ROOT/model/site-vars.php");
 
session_start();


if (isset($_SESSION['loginok']))
{
    
    echo "<font size=6>".$_SESSION['firstname']." ".$_SESSION['lastname']."</font><br>";

	if(empty($_GET['table']))
     {exit();}
    

	if(isset($_GET['page']))
     {include($fsroot.$_GET['page'].'.php');}
    else
     {include($fsroot."control/quizzstart.php");}
     
     
}
else
{
  include ($fsroot."view/form/form-login.php");
}



?>
</BODY>

</HTML>




