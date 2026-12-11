<h3>Exercise: Synthese ICND1</h3>
<a href="/learning/exo/ccna/icnd1-01/topo-icnd1.rar">Topo</a><br><br>

PC1: 192.168.1.1/24<br>
PC2: 192.168.2.1/24<br>
TECH SERVER: 192.168.3.1/24<br>
ISP SERVER: 8.8.8.8/24<br>
Smartphones: DHCP sur SIEGE-ROUTEUR 192.168.10.0/24<br>
les réseaux entre les routeurs doivent avoir des adressses publiques<br>
Pour les adresses non precisées Faire votre choix<br>


<h4>PART I: Préparation basique de l'environnement (Sur tous les Routeurs et Switchs)</h4>

<ol>
<li>Renommer tous les routeurs et switchs par les noms de la topologie
<li>Sécuriser le mode privilège par le mot de passe secret "lab"
<li>Faire une description sur toutes les interfaces utilisées
<li>Sécuriser l'accès a la console par le mot de passe "cisco"
<li>Crypter tous les mots de passe
<li>Configurer l'accès distant telnet avec le mot de passe "remote" sur le line vty 0
<li>Configurer l'accès distant ssh avec le compte "admin" et pour mot de passe "remote" sur le line vty 1
<li>Ajouter sur le serveur DNS de ISP SERVER toutes les machines de la topologie sauf les smartphones
<li>
<li>
<li>
</ol>

<h4>PART II: Adressage et Routage</h4>

<ol>
	<li>Faire l'adressage sur toute la topologie
	<li>Faire le routage OSPF afin d'assurer la communication entre tous les hôtes.
	<li>Sur SW-TECH créer les vlans en vous basant sur l'adressage et assurer le routage inter-VLANs (layer 3 Switching)
	<li>
</ol>