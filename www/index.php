<h4>Techtime</h4>

<?PHP
session_start();


if (isset($_SESSION['loginok']))
{ header("location:user.php"); } 
else
{ header("location:home.php");} 

?>