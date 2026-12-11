<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Devoir</h3>
<h4>Instructions</h4>

<?php      
$i=0;
include ("Exam/EF-01/exo1.php");
include ("Exam/EF-01/exo2.php");
include ("Exam/EF-01/exo3.php");
include ("Exam/EF-01/exo4.php");
?>




<center>*******************************BON DEVOIR****************************</center>


<hr><hr>
<a target="_blank" href ="index.php?dev=124/THEO/EXO&mode=on">+ </a>Correction<BR>