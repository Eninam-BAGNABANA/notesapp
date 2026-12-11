<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 02 - Codage ASCII</h3>



<ol>
<li>Sur votre système Windows Créer un fichier sous le format txt nommé "File.txt"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Y insérer le texte "MERCI BIEN"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ce texte a été codé sur combien d'octets
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Vérifiez la taille du fichier
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Comparer la taille du fichier à au nombre d'octets sur lesquels le texte a été codé
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Il faut noter que le code ASCII est le codage basique des textes. le contenu de votre fichier est en ASCII.<br>
	Toujours avec le code ASCII , écrire "JE T'AIME" en binaire
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=02/01/exo&mode=on">+ </a>Correction<BR>