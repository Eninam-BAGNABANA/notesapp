<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques: Switching</h3>


<ol>
<li>Adressez votre machine (PC1) avec l'adresse 192.168.1.1/24
<li>Tester l' "address learning" en exécutant la commande "ping 192.168.1.2"  depuis PC1
<li>Observer le resultat dans la table CAM sur LAB-S1 
<li>Adressez une seconde machine (PC2) avec l'adresse 192.168.1.3/24
<li>Depuis PC1 executer la commande "ping 192.168.1.3"
<li>Observer le resultat dans la table CAM sur LAB-S1 
<li>Redemarrer le switch et Afficher la table CAM
<li>Ajouter statiquement l'adresse de PC1 dans la CAM
<li>Configurer le port security avec un maximum de 2 machines avec l' option sticky et la réaction shutdown sur f0/1
<li>Tester la configuration avec 3 machines	
</ol>

<?php /*
<ol>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>

/*/ ?>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=07/TP-01/exo&mode=on">+ </a>Correction<BR>