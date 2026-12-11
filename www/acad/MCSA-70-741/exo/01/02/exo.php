<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 02: Troubleshooting</h3>

Démonstration : Résolution des problèmes de IPv4<br><br>

Cette démonstration explique comment résoudre les problèmes de IPv4 en utilisant :
Windows PowerShell et La ligne de commande.

<ol>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
Démarrez d’abord 22741A-LON-DC1. Une fois la démonstration terminée, laissez les ordinateurs virtuels allumés car vous en aurez besoin pour la démonstration suivante.<br>
Étapes de préparation<br>
Pour cette démonstration, vous avez besoin des ordinateurs virtuels 22741A-LON-DC1, 22741A-LON-SVR1, 22741A-EU-RTR, et 22741A-TOR-SVR1. Connectez-vous aux ordinateurs virtuels en tant qu’Adatum\Administrateur avec le mot de passe Pa$$w0rd.<br>
Étapes de démonstration<br>
Utilisation de Get-NetAdresseIP et ipconfig<br><br>

<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
Sur LON-SVR1, cliquez sur le bouton Démarrer, puis sur Windows PowerShell.
Cliquez sur le bouton Démarrer, entrez cmd, puis appuyez sur Entrée.<br><br>


<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
Sur LON-SVR1, cliquez avec le bouton droit sur la barre des tâches, puis sur Afficher les fenêtres côte à côte.<br><br>


<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
Dans la fenêtre Windows PowerShell, tapez la commande suivante, puis appuyez sur Entrée. <font color="red">Get-NetIPAddress -InterfaceAlias « Ethernet »</font>.<br><br>


<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
Dans la fenêtre d’invite de commandes de l’Administrateur, tapez la commande suivante, puis appuyez sur Entrée. <font color="red">ipconfig</font>.
Abordez les similitudes et différences dans la sortie de chaque commande.
Utilisation de Test-NetConnection et ping<br><br>


<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
Sur LON-SVR1, dans la fenêtre Windows PowerShell, entrez la commande suivante, puis appuyez sur Entrée. <font color="red">Test-Connexion Internet 172.16.0.1</font><br><br>

<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
Dans la fenêtre d’invite de commandes de l’Administrateur, tapez la commande suivante, puis appuyez sur Entrée. <font color="red">Ping 172.16.0.1</font><br><br>



<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
Abordez les similitudes et différences entre la sortie de chaque commande.<br><br>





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


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=exo_dir/exo&mode=on">+ </a>Correction<BR>