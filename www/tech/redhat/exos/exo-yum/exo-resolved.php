<h3>Exercise - YUM</h3>

Part I
<ol>
<li>Creer un depot RPM local sur la machine Server 1<br><br>
    
    Creation d'un point de montage pour le Lecteur DVD<br>
    <font color="blue">mkdir /media/DVD/</font><br><br>
    
    Montage du DVD sur le point de montage<br>
    <font color="blue">mount -o loop /dev/cdrom /media/DVD</font> <br><br>
    
    Creation du repertoire devant servir de depot<br>
    <font color="blue">mkdir /DEPOT-RPM/</font> <br><br>
    

    Copie de tous les packages se trouvant sur le DVD dans notre depot local<br>
    <font color="blue">cp -v /media/DVD/Packages/*.rpm /DEPOT-RPM</font><br><br>
    
    Installation des dependances du packages createrepo qui va nous servir a creer le depot<br>
    <font color="blue">rpm -i /DEPOT-RPM/deltarpm.......</font><br>
    <font color="blue">rpm -i /DEPOT-RPM/python-deltarpm.......</font><br><br>
    
    Installation du package createrepo<br>
    <font color="blue">rpm -i /DEPOT-RPM/createrepo.......</font><br><br>
    
    Configuration du repertoire /DEPOT-RPM en en RPM Repository<br>
    <font color="blue">createrepo /DEPOT-RPM/</font><br><br>
    
    Creation et Edition du fichier de configuration du depot<br>
    <font color="blue">touch /etc/yum.repos.d/mondepot.repo</font><br>
    <font color="blue">vi /etc/yum.repos.d/mondepot.repo</font><br>
      [DEPOT]<br>
      Name=First-repository<br>
      baseurl=file:///DEPOT-RPM<br>
      enabled=1<br>
      gpgcheck=0<br><br>
    
    Lister les depots configures<br>
    <font color="blue">yum repolist</font><br><br>


<br><br>

<b><li>Installer le serveur ftp</b><br><br>

    Recherche du package du serveur ftp<br>
    <font color="blue">yum search vsftpd</font><br><br>
    
    Installation du demon ftp<br>
    <font color="blue">yum install vsftpd....</font><br><br>

    Demmarrage du service<br>
    <font color="blue">systemctl start vsftpd.service</font><br><br>

    
      

<br><br>

<li><b>Transformer le depot localement accessible depuis le systeme de gestion de fichiers en un depot accessible depuis le serveur ftp</b><br><br>

    Deplacement du depot local dans l'arborescence du serveur ftp<br>
    <font color="blue">mv /DEPOT-RPM /var/ftp/</font><br><br>

    Reconfiguration du depot<br>
    <font color="blue">createrepo /var/ftp/DEPOT-RPM</font><br><br>

    Modification du Fichier de configuration<br>
      <font color="blue">vi /etc/yum.repos.d/mondepot.repo</font><br>
      baseurl=ftp://192.168.70.70/DEPOT-RPM<br><br>

    Lister les depots configures<br>
    <font color="blue">yum repolist</font><br><br>

<br><br>


</ol>



Part II
<ol>
<li>Installer la machine Desktop 3  avec GUI (IP:192.168.70.11/24 Gateway:192.168.70.70)
<li>Sur Desktop 3  Installer l'IDE Eclipse<br><br>

   yum search eclipse<br>
   yum install ecj.....<br>

<br><br>
<li>Ecrire une application java qui affiche les proprietes systeme et l'executer<br><br>

<A HREF="courses/rhcsa/exo-yum/systeminfo.java" TITLE="">Telecharger le code</A> <BR>
copier le fichier dans votre repertoire personnel<BR>
compiler avec la commande javac systeminfo.java <BR> 
Executer avec la commande java systeminfo.class<BR> 

<br><br>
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
