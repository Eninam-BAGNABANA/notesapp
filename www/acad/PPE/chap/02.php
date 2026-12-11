<h1>Projet 02: Unix</h1>
<hr><h2>Sommaire</h2>
<ul>
<li><a href="#arch"><img src="/view/pics/finger.jpg"></a>Architecture
<li><a href="#step"><img src="/view/pics/finger.jpg"></a>Etapes de Configuration
<li><a href="#rec"><img src="/view/pics/finger.jpg"></a>Cahier de Recettes
</ul>


<hr><h4 id="arch">Architecture</h4>
<img src="DOC/UNIX/ARCH-01.jpeg">



<hr><h4 id="step">ETAPEs de Configuration</h4>

<?php  $n=0;  ?>

<?php $n++ ; echo " ETAPE $n : ";   ?>Installation du Controlleur de domaine (FreeIPA, ...)<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Configuration d'une autorité de Certification PKI<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Configuration du serveur DHCP<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Configuration du serveur DNS<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Configuration du serveur NTP<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Créer des comptes utilisateurs sur le contrôleur de domaine avec configuration du 2FA (Password + OTP)  <br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Joindre une machine Linux au domaine<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Joindre une machine Windows au Domaine<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Configuration de l'accès distant (SSH, HTTP)<br>

<?php $n++ ; echo " ETAPE $n : ";   ?>Configuration du partage de fichiers en réseau (NFS, SAMBA, CIFS) <br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Configuration des autorisations et restrictions d'utilisation des commandes privilégiées par les groupes d'utilisateurs (SUDO)<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Installation et Configuration du serveur Apache pour l'hébergement d'Applications Web<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Configuration des règles de gestion HBAC et RBAC : Les règles de gestion<br>
<?php $n++ ; echo " ETAPE $n : ";   ?>Configuration des relations d’approbation avec un Domaine Active Directory windows<br>




<hr><h4 id="rec">Cahier de Recettes</h4>

<ol>

<li> <font color="red">Authentification Centralisée</font> : - Créer un compte utilisateur sur le contrôleur de domaine et se connecter à une des machines Linux du domaine via ce compte utilisateur<br><br>

<li> <font color="red">Authentification Centralisée</font> : - Créer un compte utilisateur sur le contrôleur de domaine et se connecter à une des machines Windows du domaine via ce compte utilisateur<br><br>



<li><font color="red">Double Factor Authentication</font> :  - Se connecter sur une machine jointe au domaine avec un compte Utilisateur du contrôleur de domaine et constater qu'il faut faire usage d'une application d'authentification depuis un Téléphone pour avoir accès<br><br>

<li><font color="red">Double Factor Authentication</font> :  -  Installer sur un téléphone l'application Google Authenticator.	Créer un nouvel Utilisateur en configurant le 2FA via Google Authenticator. Depuis votre Téléphone scanner le code barre fourni. Terminer la création puis faire la connexion de ce nouveau compte sur une machine jointe au domaine. Constater l'obligation de passer par le 2FA pour avois accès<br><br>

<li><font color="red">Double Factor Authentication</font> :  - (Cas 2FA Configurée uniquement pour la première connexion)	Créer des identifiants à un nouvel utilisateur . Faire une toute première connexion avec ce compte utilisateur sur une machine jointe au domaine. Constater que l'accès est conditionné par une double authentification et la modification  du mot de passe par défaut<br><br>


<li>  <font color="red">Relation d'approbation</font> : Se connecter sur une machine du domaine avec un compte d'un autre sous-domaine sous Active Directory<br><br>

<li>  <font color="red">Partage de ressources</font> : Se connecter sur une machine du domaine et accéder à des répertoires partagés depuis un serveur<br><br>


<li>  <font color="red">Partage de ressources (FTP) </font> : Télécharger et Téléverser des fichiers sur le serveur ftp depuis un client<br><br>


<li>  <font color="red">Connexion Sécurisée</font> : Se connecter à distance sur une machine du domaine via une connexion sécurisée SSH<br><br>

<li>  <font color="red">Hébergement de site web (Apache)</font> : Accéder à deux sites web différents hébergés sur le serveur<br><br>


<li>  <font color="red">Autorité de Certification (PKI) </font> : Accéder à un site hébergé sur le serveur, et constater que le site est en « https »<br><br>



</ol>

<hr>
Configurations SUDO : faire des configurations afin de donner des privilèges ou non à des utilisateurs



Configuration du serveur ftp : configurer le serveur de sorte à autoriser les connexions ftp (pour le chargement et téléchargement des fichiers)


Partages de fichiers : permet de partager des fichiers entre les machines de différents systèmes d’exploitation

Configuration des règles de gestion HBAC et RBAC (gestion des controles d’accès)


Les relations d’approbation avec un Domaine Active Directory windows.





1.	Authentification Centralisée : Créer un compte utilisateur sur le contrôleur de domaine et se connecter à une des machines cliente du domaine via ce compte utilisateur

2.	Double Factor Authentication : Se connecter au contrôleur de domaine avec un utilisateur dont OTP est activé et constaté qu’il faut deux (02) facteurs d’authentification (password et le otp généré)

3.	Configurations SUDO : faire des configurations afin de donner des privilèges ou non à des utilisateurs

4.	FTP : 


5.	Partages de ressources : se connecter à une machine et accéder aux ressources partagées

6.	Connexion SSH : Se connecter à distance sur une machine du domaine avec un compte utilisateur du domaine vi ssh

7.	 HBAC : Tester l’accès d’une machine via des services sur un hôte spécifique

8.	RBAC : Autoriser un utilisateur à jouer le rôle d’administrateur (modifier le mot de passe d’un utilisateur)


