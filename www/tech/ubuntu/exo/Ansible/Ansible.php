<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Ansible Configuration</h3>

Manager
Node-1
Node-2


<ol>
<li>Installer la VM qui va servir de Manager (Ubuntu Server 10.0.0.38/24)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Installer la VM qui va servir de Node-1 (Ubuntu Server 10.0.0.40/24)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Installer la VM qui va servir de Node-2 (Ubuntu Server 10.0.0.41/24)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur le Manager Installer le paquet sshpass qui servira ultérieurement pour se connecter en SSH avec Ansible.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/sshpass.png">
	</font><br><br>';     }   ?>

<li>Créer un utilisateur pour gérer Ansible
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/user.png">
	</font><br><br>';     }   ?>
<li>Se connecter avec le compte utilisateur de gestion
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/userconnect.png">
	</font><br><br>';     }   ?>



<li>Installer Ansible
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/installansible-1.png"><br><br>
<img src="exo/Ansible/installansible-1.png">
	</font><br><br>';     }   ?>

<li>Vérifier la version d'Ansible installée
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/ansible-version.png">
	</font><br><br>';     }   ?>

<li>Faire la configuration DNS sur le Manager
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/DNS-1.png"><br><br>
<img src="exo/Ansible/DNS-2.png">
	</font><br><br>';     }   ?>

<li>Inventaire des nodes
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/inventaire-1.png"><br><br>
<img src="exo/Ansible/inventaire-2.png">
	</font><br><br>';     }   ?>

<li>Tester la connectivité SSH avec les nodes.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/ssh-1.png"><br><br>
<img src="exo/Ansible/ssh-2.png"><br><br>
<img src="exo/Ansible/ssh-3.png"><br><br>
<img src="exo/Ansible/ssh-4.png">
	</font><br><br>';     }   ?>

<li>Tester un ping Ansible sur les nodes
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/pingtest.png"><br><br>

La réponse est positive lorsque le test répond par pong
	</font><br><br>';     }   ?>

<li>Génération du hash de mot de passe avec Ansible
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/passhash.png"><br><br>
	</font><br><br>';     }   ?>

<li>Création de l'utilisateur "ansible-user" sur les nodes
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/usercreate-1.png"><br>
<img src="exo/Ansible/usercreate-2.png"><br>
</font><br><br>';     }   ?>

<li>Ajouter l'utilisateur "ansible-user" dans le groupe sudo sur les nodes afin qu il puisse faire usage de la commande sudo.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/sudogroup-1.png"><br>
<img src="exo/Ansible/sudogroup-2.png"><br>
	</font><br><br>';     }   ?>

<li>Vérifier si l'utilisateur a affectivement la permission sudo
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/sudoverif-1.png"><br>
<img src="exo/Ansible/sudoverif-2.png"><br><br>
le mot SUCCESS indique que c\'est vérifié
	</font><br><br>';     }   ?>
<li>Générer sa paire de clefs SSH
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/sshkeygen.png"><br><br>
passphrase : user
	</font><br><br>';     }   ?>
<li>Envoyer la clef publique aux nodes
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/sshkeysend-1.png"><br>
<img src="exo/Ansible/sshkeysend-2.png"><br>
	</font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol><br><br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<font color="red">Installation dans un environnement virtuel</font>

<ol>
<li>Installez le paquet python3-venv, ce qui permettra de créer des environnement de travail virtuel
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/venv.png">
	</font><br><br>';     }   ?>


<li>Créer votre environement virtuel de travail
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/virtualenv.png"><br><br>
<img src="exo/Ansible/virtualenv-1.png">
	</font><br><br>';     }   ?>

<li>Activer l'enviromment virtuel "ANSIBLE"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/envactivate.png">
	</font><br><br>';     }   ?>


<li>Installez Ansible dans votre environnement virtuel
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/installansible-env-1.png">
	</font><br><br>';     }   ?>

<li>Deactivate Virtual environment
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/Ansible/envdeactivate.png">
	</font><br><br>';     }   ?>


</ol>


<a target="_blank" href ="index.php?exo=Ansible/Ansible&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>