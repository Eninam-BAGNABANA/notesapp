<h3>Exercise - Networking</h3>

<ol>
<li> Creer une machine virtuelle Desktop 2 avec les parametres suivants:
	<ul>
	<li>HDD = 40 Go
	<li>RAM = 2 Go
	<li>OS = RHEL 7.0
	<li>Network Card: VMnet 3 (192.168.50.0/24)
	<li>Root password: lab
	<li>First user : user1 (password:user1)
    </ul><br>
<li> Renommer la machine par le nom Desktop2.lab.tg<br>
<li> Faire L'adressage statique de la machine avec l'adresse 192.178.50.10<br>
<li> Ajouter dans le ficher /etc/hosts les adresses des machines Desktop1.lab.tg , Server1.lab.tg et Desktop2.lab.tg<br>
<li> Sur Server1.lab.tg Ajouter une seconde carte reseau (VMnet 3)
<li> Adresser statiquement la nouvelle carte reseau par l'adresse 192.168.50.50
<li> Sur Server1.lab.tg Ajouter dans le ficher /etc/hosts les adresses des machines Desktop1.lab.tg , Server1.lab.tg et Desktop2.lab.tg<br>
<li> Toujours sur Server1.lab.tg  tester la connectivite avec Desktop1.lab.tg puis avec Desktop2.lab.tg
</ol>