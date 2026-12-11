<h3>Exercise - YUM</h3>
<A HREF="index.php?page=exos/exo-yum/exo-resolved" TITLE="">Resolution</A> <BR>
Part I
<ol>
<li>Creer un depot RPM local sur la machine Server 1
<li>Installer le serveur ftp
<li>Transformer le depot localement accessible depuis le systeme de gestion de fichiers en un depot accessible depuis le serveur ftp
</ol>


Part II
<ol>
<li>Installer la machine Desktop 3  avec GUI (IP:192.168.70.11/24 Gateway:192.168.70.70)
<li>Sur Desktop 3  Installer l'IDE Eclipse
<li>Ecrire une application java qui affiche les proprietes systeme et l'executer
<li> Creer une machine virtuelle Desktop 4 avec les parametres suivants:
	<ul>
	<li>HDD = 40 Go
	<li>RAM = 2 Go
	<li>OS = none
	<li>Network Card: VMnet 2 
	</ul><br>
<li>Sur Desktop 4 , Installer RHEL 7 a distance depuis le serveur ftp de Server1
<li>Creer une machine virtuelle Desktop 5 avec les parametres suivants:
	<ul>
	<li>HDD = 40 Go
	<li>RAM = 2 Go
	<li>OS = none
	<li>Network Card: VMnet 2 
	</ul><br>
<li>Installer sur Desktop 5 l'OS RHEL 6.1
<li>Sur Desktop 5 Faire la mise a jour du systeme RHEL 6.1 vers RHEL 7 a partir de l'image ISO
<li>Sur Desktop 1 (NO GUI) Installer l'outil graphique GNOME 3 depuis le RPM Repository de Server 1
</ol>
