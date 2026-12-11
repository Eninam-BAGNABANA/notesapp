<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE: BASH-Script 1</h3>
Ecrire un Script qui vous demande de:
<ol>
<li>Saisir votre prénom au clavier
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Affiche à l'écran BRAVO votre prénom saisi
<?php   if ($mode=="on") { echo'<br><br>  <font color="blue">

#!/bin/bash<br>
echo "Veuillez saisir votre prénom"<br>
read name<br>
echo "Bravo $name"<br>

</font><br><br>';     }   ?>


</ol>






<hr><hr>
<a target="_blank" href ="index.php?exo=script-01/exo&mode=on">+ </a>Correction<BR>



