<h3>Devoir 2</h3>

NB : Présentation du devoir (1 point)

<hr><h4>Exercice 1 : SSH Connection on RHEL 7 (8 Points)</h4>

1.	La première fois qu'un utilisateur utilise ssh pour se connecter à un serveur particulier, la commande ssh stocke la clé publique du serveur dans un fichier. Donner le nom de ce fichier.<br><br>

 <font color="blue">~/.ssh/known_hosts</font><br><br>



2.	Quelle action l’utilisateur doit mener au cas ou la clef publique est modifiée sur le serveur ?<br><br>
3.	Donner le nom du fichier qui stocke la clef publique sur le serveur<br>
<font color="blue">/etc/ssh/ssh_host_rsa_key.pub</font><br><br>


4.	Citer les étapes de l’établissement d’une connexion « SSH Key-based Authentication »<br>
<font color="blue">
Key generation<br>
Copy key to another system
</font><br><br>

5.	Quelle commande permet à l’utilisateur de générer ses clefs ?<br>
<font color="blue">ssh-keygen </font><br><br>

6.	Dans quels fichiers par défaut sont stockés ses clefs privée et publique ?<br><br>
 <font color="blue">
the private key ~/.ssh/id_rsa<br>
the public key ~/.ssh/id_rsa.pub<br>
</font><br><br>



7.	Quelle commande permet de transférer sa clef publique a un compte utilisateur distant ?<br>
 <font color="blue">ssh-copy-id</font><br><br>


8.	Quel est le principal fichier de configuration du serveur SSH ?<br>
 <font color="blue">/etc/ssh/sshd_config</font>


 
<hr><h4>Exercice 2 : SELINUX (8 Points)</h4>
1.	Définir SELINUX<br><br>
2.	Décrivez le problème de sécurité du poste pour lequel SELINUX a été créé<br><br>
3.	Citer et décrire les 3 modes de fonctionnement de SELINUX<br><br>
4.	Quelle commande nous affiche le mode actuel ?<br><br>
5.	Quelle commande nous affiche le contexte SELINUX du contenu du répertoire courant ?<br><br>
6.	Quelle commande nous affiche le contexte SELINUX des processus ?<br><br>
7.	Décrire les étapes de la désactivation du SELINUX<br><br>
8.	Citer les 2 outils (ou commandes) nous permettant de configurer les regles SELINUX.<br><br>



<hr><h4>Exercice 3 : Windows Security (3 Points)</h4>
1.	Citer 5 outils qui établissent et/ou appliquent les règles de sécurité.<br><br>
2.	Décrire le fonctionnement du GPO. (1 point)<br><br>
3.	Quel outil natif s’il est configuré contrôle la communication du poste avec d’autres équipements dans un réseau informatique IP ?<br><br>
4.	Quelles sont toutes les actions que vous allez mener si l’on vous remettait un poste Windows 10 non joint a un domaine pour configurer sa sécurité ? (1 point)<br><br>



…………………….BON DEVOIR ………………………

