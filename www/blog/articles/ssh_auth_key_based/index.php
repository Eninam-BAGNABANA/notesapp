<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> guide_phead("SSH Authentification par clef");
?>



<?php  //include ("../../front/page/init.php");  ?>

<h3>SSH Authentification par clef</h3>

L'utilisateur peut initier une connexion ssh via une authentification basée sur une paire de clefs (publique et privée).<br><br><br><br>

<b>Quelle est la procédure ?</b><br><br>

<b>Etape 1 :</b> Générer sa paire de clefs ssh . Vous pouvez le faire avec l'outil ssh-keygen. La génération peut se faire avec ou sans un pasphrase.<br><br>

<b>Etape 2 :</b> Envoyer la clef publique sur le serveur ssh . Envoyer la clef à l'administrateur du serveur soit avec l'outil ssh-copy-id<br><br>

<b>Etape 3 :</b> Initier la connexion en utilisant en paramètre la clef privée<br><br><br><br>


<b>Quelle serait l'avantage de générer la paire de clefs sans passphrase ?</b><br><br>
Pratique et utile pour des actions ou scripts automatisés 

