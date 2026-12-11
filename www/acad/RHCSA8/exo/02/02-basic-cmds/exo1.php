<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>
<h3>Exercise: Commandes de base</h3>

<hr>
Sur VMWare Workstation créer une VM nommée "RH-GUI-1" avec les paramètres ci-dessous:
<ul>
<li>HDD: 60 Go
<li>RAM: 2 Go
<li>CPU: 2 cores
<li>Root Password: lab
<li>First user: pseudo=user1 , password=user
</ul>
<hr>



<ol>
<li>Démarrer votre machine RHEL8.1 et  ouvrir le terminal
<li>Dans quel Shell vous vous retrouvez?
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
BASH
</font><br><br>';     }   ?>

<li>Changez le Shell actif pour passer dans l'environnement sh
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[student@localhost ~]$ /bin/sh<br>
[student@localhost ~]$ sh<br><br>
</font><br><br>';     }   ?>


<li>Retournez dans le Shell par defaut
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
sh-4.2$ bash
</font><br><br>';     }   ?>

<li>Afficher le repertoire courant <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[student@localhost ~]$ pwd
</font><br><br>';     }   ?>

<li>Modifier la langue du clavier en la mettant en Anglais <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[student@localhost ~]$ setxkbmap us
</font><br><br>';     }   ?>

<li>Modifier la langue du clavier en la mettant en Francais <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[student@localhost ~]$ setxkbmap fr
</font><br><br>';     }   ?>


<li>Retournez dans votre langue originale <BR>
toujours avec la commande setckbmap choisir la langue de votre propre clavier<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Déplacez vous dans la console virtuelle 2 <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Ctrl-Alt-F2<BR><BR>
</font><br><br>';     }   ?>



<li>9.	Dans la console virtuelle 2 Modifier la langue du clavier en la mettant en Anglais
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
loadkeys us<BR><BR>
</font><br><br>';     }   ?>


<li>10.	Dans la console virtuelle 2 Modifier la langue du clavier en la mettant en Francais
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
loadkeys fr<BR><BR>
</font><br><br>';     }   ?>



<li>11.	Retournez dans votre langue originale <BR>
toujours avec la commande loadkeys choisir la langue de votre propre clavier<BR><BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>12.	Retournez dans la console virtuelle 1 <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Ctrl-Alt-F1<BR><BR>
</font><br><br>';     }   ?>

<li>Déplacez vous sur le bureau de l’utilisateur user1 <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Effacez le terminal <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Afficher l’historique de vos commandes <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Dans quel fichier l’historique est enregistre <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Ouvrir ce fichier <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Afficher les 4 premieres lignes de ce fichier <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Afficher les 3 dernieres lignes de ce fichier <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Afficher le nom de la machine <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Modifier le nom de la machine par “LAB” <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Identifiez l’architecture de votre systeme <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Modifier le mot de passe de l’utilisateur Student par Admin2017 <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Quel est repertoire qui stocke les fichiers speciaux? <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Quel est repertoire qui stocke les repertoires des utilisateurs? <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Quell est le nom du fichier special qui represente un disque dur SATA? <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Quell est le nom du fichier special qui represente un disque dur IDE? <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Afficher le calendrier en francais <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Modifier la langue du systeme en la mettant en francais <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Modifier l’heure du systeme <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Modifier la date du systeme <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Afficher la date <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Afficher l’heure <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Dans quel fichier est enregistre l’ensemble des shells disponibles sur le systeme <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Afficher le contenu de ce fichier <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Creer en une seule commande les fichiers File1 File2 File3 sur le bureau <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Creer en une seule ligne de commande sur le bureau le repertoire REP1 et son sous repertoitre REP2 REP2 ayant REP3 comme sous repertoire <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Creeer le fichier VAL dans le repertoire personnel de Student <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Creer les liens symboliques et physique du fichier VAL sur le bureau <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Eteindre le systeme toujours depuis le terminal <BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>

<hr><hr>
<a target="_blank" href ="index.php?exo=LAB-1/02-basic-cmds/exo&mode=on">+ </a>Correction<BR>


<hr><hr>



Demarrer votre machine RHEL7 et  ouvrir le terminal

7.	Retournez dans votre langue originale
8.	Deplacez vous dans la console virtuelle 2
9.	Dans la console virtuelle 2 Modifier la langue du clavier en la mettant en Anglais
loadkeys us
10.	Dans la console virtuelle 2 Modifier la langue du clavier en la mettant en Francais
loadkeys fr
11.	Retournez dans votre langue originale
12.	Retournez dans la console virtuelle 1
Ctrl+Alt+F1
13.	Deplacez vous sur le bureau de l’utilisateur student
14.	Effacez le terminal
15.	Afficher l’historique de vos commandes
16.	Dans quel fichier l’historique est enregistre
17.	Ouvrir ce fichier
18.	Afficher les 4 premieres lignes de ce fichier
19.	Afficher les 3 dernieres lignes de ce fichier
20.	Afficher le nom de la machine
21.	Modifier le nom de la machine par “LAB”
[root@localhost student]# hostname LAB
22.	Identifiez l’architecture de votre systeme
[root@localhost student]# uname -p
23.	Modifier le mot de passe de l’utilisateur Student par Admin2017
24.	Quel est repertoire qui stocke les fichiers speciaux?
/dev/
25.	Quel est repertoire qui stocke les repertoires des utilisateurs?
26.	Quell est le nom du fichier special qui represente un disque dur SATA?
sda
27.	Quell est le nom du fichier special qui represente un disque dur IDE?
hda
28.	Afficher le calendrier en francais
[eninam@localhost ~]$ LANG=fr_FR.utf8 cal
29.	Modifier la langue du systeme en la mettant en francais
[root@localhost eninam]# localectl set-locale LANG=fr_FR.utf8
30.	Modifier l’heure du systeme
31.	Modifier la date du systeme
32.	Afficher la date
33.	Afficher l’heure
34.	Dans quell fichier est enregistre l’ensemble des shells disponibles sur le systeme
35.	Afficher le contenu de ce fichier
36.	Creer en une seule commande les fichiers File1 File2 File3 sur le bureau
37.	Creer en une seule ligne de commande sur le bureau le repertoire REP1 et son sous repertoitre REP2 REP2 ayant REP3 comme sous repertoire
38.	Creeer le fichier VAL dans le repertoire personnel de Student


Deplacez vous sur le bureau de l’utilisateur student
