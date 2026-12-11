

<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercice 03 : Create multiple Users  </h3>

Ecrire un script qui va créer 100 Utilisateurs "Student1 à Student100" ayant tous pour meme mot de passe "user"<br>




<?php   if ($mode=="on") { echo'<br>  <font color="blue">
-----------------------------------------------------------<br>
#!/bin/bash<br>
for b in $(seq 100)<br>
do<br>
adduser Student$b -p j97cedA5BXEiQ<br>
done<br>
----------------------------------------------------------<br><br>
Le hash du mot de passe ne sera pas le meme sur des machines différentes
</font><br><br>';     }   ?>

<hr><hr>
<a target="_blank" href ="index.php?exo=19/script-03/exo&mode=on">+ </a>Correction<BR>