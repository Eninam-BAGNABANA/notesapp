<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01: Basic Scripts</h3>

<ol>
<li>Ecrire un script (welcome.sh) qui affiche "WELCOME" à l'écran
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    ---------------------------<br>
    #!/bin/bash<br>
    echo "WELCOME"<br>
    ---------------------------
    </font><br><br>';     }   ?>
<li>Ecrire un script (bravo.sh) qui vous demande de saisir votre prénom au clavier et affiche "BRAVO Votre-prénom".
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    -------------------------------------<br>
    #!/bin/bash<br>
    echo "Veuillez saisir votre prénom"<br>
    read name<br>
    echo "Bravo $name"<br>
    -------------------------------------
	</font><br><br>';     }   ?>
<li>Ecrire un Script (filetestor.sh) qui teste un fichier mis en argument et vous dit si c'est un fichier ou pas
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
     -------------------------------------<br>
#!/bin/bash<br><br>

if [ -f $1 ]<br>
then echo "YES $1 est un fichier"<br>
else echo "$1 n\'est pas fichier"<br>
fi<br>
     -------------------------------------

	</font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=19/script-01/exo&mode=on">+ </a>Correction<BR>