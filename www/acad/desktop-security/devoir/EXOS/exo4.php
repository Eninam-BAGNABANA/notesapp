<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>:  Troubleshooting sous Linux (5 Points)</h3>


<ol>
<li>Qu'est ce que le SELINUX et quelle est la problématique résolu par SELINUX?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer et décrire les 3 modes de fonctionnement de SELINUX
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer les 2 outils (ou commandes) nous permettant de configurer les règles SELINUX.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Décrire les étapes de la désactivation du SELINUX
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle commande nous affiche le contexte SELINUX des processus ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle commande nous affiche le contexte SELINUX du contenu du répertoire courant ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


Scenario:
<p>Vous êtes le responsable informatique d’un commerce qui a 3 caissières qui s’alternent au guichet. L’une d’elle « Sophie KOSSIDJIN » a oublie son mot de passe après un mois de congés. Vu que les caissières n’ont pas les droits requis pour modifier leur mot de passe, Sophie a fait une requête auprès de l’administration pour un nouveau mot de passe. Requête acceptée c’est vous qui êtes chargé de le faire. Le commerce utilise un système de génération de mot de passe autonome vis-à-vis du serveur qui a RHEL comme système d’exploitation. Ce système après génération envoie directement le mot de passe en clair uniquement à l’utilisateur, Le responsable informatique ne recoit que le hash du mot de passe et l’utilisateur n’a pas le droit de communiquer son mot de passe.</p>



<ol>
<li>Modifier le mot de passe de Sophie. Son pseudo est « sophie » (décrire de façon très détaillée les étapes pour le faire)(1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
- Ouvrir en édition le fichier /etc/shadow<br>
- Rechercher la ligne de l\'utilisateur Sophie<br>
- Modifier le hash de son mot de passe par le nouveau hash recu<br>
	</font><br><br>';     }   ?>
<li>Le compte de Sophie a été verrouillé lors depuis qu’elle est partie en congés. Déverrouiller le compte de Sophie.(1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<font color="blue">[user@redhat ~]$ passwd -u sohpie</font><br><br>
	</font><br><br>';     }   ?>
</ol>


