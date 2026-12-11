<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>:   (20 Points)</h3>

Télécharger la Topologie sur  <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>

<ol>
<li>Renommer les routeurs et switchs par les noms qu'ils portent sur la topologie<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    Switch(config)#hostname DMZ<br>
DMZ(config)#<br><br>

Switch(config)#hostname LOCAL<br>
LOCAL(config)#<br><br>

Switch(config)#hostname SWITCH-AP<br>
SWITCH-AP(config)#<br><br>

Switch(config)#hostname CORE-SWITCH<br>
CORE-SWITCH(config)#<br><br>

Router(config)#hostname LOCAL-ROUTER<br>
LOCAL-ROUTER(config)#<br><br>

	</font><br><br>';     }   ?>

<li>Créer les comptes utilisateurs "admin", "user" ayant respectivement comme mot de passe "adminsec" "usersec" sur tous les switchs et le routeur "LOCAL-ROUTER"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
DMZ(config)#username admin password adminsec<br>
DMZ(config)#username user password usersec<br><br>

LOCAL(config)#username admin password adminsec<br>
LOCAL(config)#username user password usersec<br><br>

SWITCH-AP(config)#username admin password adminsec<br>
SWITCH-AP(config)#username user password usersec<br><br>

CORE-SWITCH(config)#username admin password adminsec<br>
CORE-SWITCH(config)#username user password usersec<br><br>

LOCAL-ROUTER(config)#username admin password adminsec<br>
LOCAL-ROUTER(config)#username user password usersec<br><br>


	</font><br><br>';     }   ?>

<li>Sécuriser l'acccès au mode privilege par le mot de passe "cisco" , configurer l'accès à la console  et l'accès distant telnet par l'authentification via les comptes utilisateurs sur tous les switchs et le routeur "LOCAL-ROUTER"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
DMZ(config)#enable password cisco<br>
DMZ(config)#line console 0<br>
DMZ(config-line)#login local<br>
DMZ(config-line)#line vty 0 4<br>
DMZ(config-line)#transport input telnet<br>
DMZ(config-line)#login local<br><br>

LOCAL(config)#enable password cisco<br>
LOCAL(config)#line console 0<br>
LOCAL(config-line)#login local<br>
LOCAL(config-line)#line vty 0 4<br>
LOCAL(config-line)#transport input telnet<br>
LOCAL(config-line)#login local<br><br>

SWITCH-AP(config)#enable password cisco<br>
SWITCH-AP(config)#line console 0<br>
SWITCH-AP(config-line)#login local<br>
SWITCH-AP(config-line)#line vty 0 4<br>
SWITCH-AP(config-line)#transport input telnet<br>
SWITCH-AP(config-line)#login local<br><br>


CORE-SWITCH(config)#enable password cisco<br>
CORE-SWITCH(config)#line console 0<br>
CORE-SWITCH(config-line)#login local<br>
CORE-SWITCH(config-line)#line vty 0 4<br>
CORE-SWITCH(config-line)#transport input telnet<br>
CORE-SWITCH(config-line)#login local<br><br>

LOCAL-ROUTER(config)#enable password cisco<br>
LOCAL-ROUTER(config)#line console 0<br>
LOCAL-ROUTER(config-line)#login local<br>
LOCAL-ROUTER(config-line)#line vty 0 4<br>
LOCAL-ROUTER(config-line)#transport input telnet<br>
LOCAL-ROUTER(config-line)#login local<br><br>


	</font><br><br>';     }   ?>


<li>Nous disposons des VLANs suivants :<br><br>
	- DMZ 10.0.50.0/29  réservé pour les serveurs<br>
	- GUEST 10.0.10.0/24 Réservé pour les Visiteurs<br>
	- LOCAL 10.0.20.0/24 Réservé pour le personnel<br><br>

En considérant que :<br><br>
- Les visiteurs et le personnel peuvent se connecter au switch "SWITCH-AP"<br>
- Seuls le personnel peut se connecter au switch "LOCAL"<br>
- Les visiteurs et le personnel ne doivent pas  se connecter au switch "DMZ" <br>
- Le personnel a un accès sans fil via l'AP "PERSONAL-AP"<br>
- Les Visiteurs ont un accès sans fil via l' AP "GUEST-AP"<br><br>

Configurer les VLANs sur le switch "LOCAL" <br>
Grace au VTP Les répliquer sur les autres switchs<br>
Ajouter les interfaces aux VLANs en tenant compte des paramètres définis plus haut <br><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LOCAL(config-vlan)#name DMZ<br>
LOCAL(config-vlan)#vlan 20<br>
LOCAL(config-vlan)#name GUEST<br>
LOCAL(config-vlan)#vlan 30<br>
LOCAL(config-vlan)#name LOCAL<br><br>

LOCAL(config)#vtp mode server<br>
Device mode already VTP SERVER.<br>
LOCAL(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>

DMZ(config)#vtp mode client<br>
Setting device to VTP CLIENT mode.<br>
DMZ(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>

SWITCH-AP(config)#vtp mode client<br>
Setting device to VTP CLIENT mode.<br>
SWITCH-AP(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>

CORE-SWITCH(config)#vtp mode client<br>
Setting device to VTP CLIENT mode.<br>
CORE-SWITCH(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>

LOCAL(config)#int f0/6<br>
LOCAL(config-if)#switchport mode trunk<br><br>


SWITCH-AP(config)#int f0/1<br>
SWITCH-AP(config-if)#switchport mode trunk<br><br>


LOCAL(config)#int range f0/1-5<br>
LOCAL(config-if-range)#switchport access vlan 30<br>
LOCAL(config-if-range)#int range f0/7-24<br>
LOCAL(config-if-range)#switchport access vlan 30<br>
LOCAL(config-if-range)#int range g0/1-2<br>
LOCAL(config-if-range)#switchport access vlan 30<br><br>


SWITCH-AP(config)#int f0/3<br>
SWITCH-AP(config-if)#switchport access vlan 30<br>
SWITCH-AP(config-if)#int f0/2<br>
SWITCH-AP(config-if)#switchport access vlan 20<br><br>


	</font><br><br>';     }   ?>


<li>Adressez statiquement les 2 serveurs et le PC "admin" et dynamiquement tous les autres hôtes en configurant "CORE-SWITCH" comme serveur DHCP<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
CORE-SWITCH(config)#ip dhcp excluded-address 10.0.10.1<br>
CORE-SWITCH(config)#ip dhcp excluded-address 10.0.20.1<br>
CORE-SWITCH(config)#ip dhcp excluded-address 10.0.20.2<br><br>

CORE-SWITCH(config)#ip dhcp pool GUEST<br>
CORE-SWITCH(dhcp-config)#network 10.0.10.0 255.255.255.0<br>
CORE-SWITCH(dhcp-config)#default-router 10.0.10.1<br><br>

CORE-SWITCH(dhcp-config)#ip dhcp pool LOCAL<br>
CORE-SWITCH(dhcp-config)#network 10.0.20.0 255.255.255.0<br>
CORE-SWITCH(dhcp-config)#default-router 10.0.20.1<br><br>


CORE-SWITCH(config)#int vlan 20<br>
CORE-SWITCH(config-if)#ip address 10.0.10.1 255.255.255.0<br><br>

CORE-SWITCH(config-if)#int vlan 30<br>
CORE-SWITCH(config-if)#ip address 10.0.20.1 255.255.255.0<br><br>


CORE-SWITCH(config)#int vlan 10<br>
CORE-SWITCH(config-if)#ip address 10.0.50.1 255.255.255.248<br><br>


	</font><br><br>';     }   ?>

<li>Configurer le routage inter VLANs sur le switch "CORE-SWITCH" et définir comme route par défaut  la route vers le routeur <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
CORE-SWITCH(config)#ip routing<br><br>

CORE-SWITCH(config)#int f0/6<br>
CORE-SWITCH(config-if)#no switchport<br>
CORE-SWITCH(config-if)#ip address 192.168.1.1 255.255.255.252<br><br>

CORE-SWITCH(config)#ip route 0.0.0.0 0.0.0.0 fastEthernet 0/6<br><br>


	</font><br><br>';     }   ?>



<li>Nous disposons de 2 adresss IP publiques 41.67.89.10/24 et 41.67.89.11/24 pour communiquer avec l'ISP et Internet.<br>
	Configurer la route par défaut sur "LOCAL-ROUTER" et le PAT pour communiquer avec l'extérieur <br>
	Configurer le routage vers les VLANs locaux<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LOCAL-ROUTER(config)#int f0/0<br>
LOCAL-ROUTER(config-if)#ip address 192.168.1.2 255.255.255.252<br>
LOCAL-ROUTER(config-if)#no shutdown<br><br>

LOCAL-ROUTER(config)#ip route 0.0.0.0 0.0.0.0 s0/0/0<br><br>


LOCAL-ROUTER(config)#int s0/0/0<br>
LOCAL-ROUTER(config-if)#ip address 41.67.89.11 255.255.255.0<br><br>


LOCAL-ROUTER(config)#access-list 10 permit any<br>
LOCAL-ROUTER(config)#ip nat inside source list 10 int s0/0/0 overload<br>
LOCAL-ROUTER(config)#int f0/0<br>
LOCAL-ROUTER(config-if)#ip nat inside<br>
LOCAL-ROUTER(config-if)#int s0/0/0<br>
LOCAL-ROUTER(config-if)#ip nat outside<br><br>


LOCAL-ROUTER(config)#ip route 10.0.50.0 255.255.255.248 f0/0<br>
LOCAL-ROUTER(config)#ip route 10.0.10.0 255.255.255.248 f0/0<br>
LOCAL-ROUTER(config)#ip route 10.0.20.0 255.255.255.248 f0/0<br><br>





	</font><br><br>';     }   ?>

<li>Faire un NAT Statique entre le Serveur "PUBLIC" et l'adresse 41.67.89.10 pour qu'il soit accessible depuis l'internaute<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

LOCAL-ROUTER(config)#ip nat inside source static 10.0.50.2 41.67.89.10<br>
LOCAL-ROUTER(config)#int f0/0<br>
LOCAL-ROUTER(config-if)#ip nat inside<br>
LOCAL-ROUTER(config-if)#int s0/0/0<br>
LOCAL-ROUTER(config-if)#ip nat outside<br><br>

	</font><br><br>';     }   ?>

<li>Configurer une aggrégation de liens entre les Switchs "DMZ" et "CORE-SWITCH" pour augmenter la capacité de transfert vers le serveur<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
DMZ(config)#int range f0/1-3<br>
DMZ(config-if-range)#channel-group 1 mode active<br><br>



DMZ(config)#int port-channel 1<br>
DMZ(config-if)#switchport mode trunk<br><br>


CORE-SWITCH(config)#int range f0/1-3<br>
CORE-SWITCH(config-if-range)#channel-group 1 mode passive<br><br>

CORE-SWITCH(config)#int port-channel 1<br>
CORE-SWITCH(config-if)#switchport mode trunk<br><br>


DMZ#sh vlan<br><br>

DMZ(config)#int range f0/4-5<br>
DMZ(config-if-range)#switchport access vlan 10<br><br>


	</font><br><br>';     }   ?>
<li>Configurer un ou des ACLs pour <br>
	- Empêcher toute communication du serveur "PRIVATE" avec l'extérieur<br>
	- Autoriser uniquement l'accès web http et https sur le serveur "PUBLIC" depuis l'extérieur<br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="red">
Correction</font><br>
- L\'internaute accède au web du serveur (NAT Statique) 41.67.89.10 <font color="blue">(4 Points)</font> <br>
- Un laptop du réseau Local a accès à Google 43.10.50.10 <font color="blue">(4 Points)</font><br>
- Pas de LED orange entre "DMZ" et "CORE-SWITCH" (Aggregation de liens) <font color="blue">(4 Points)</font><br>
- SWITCH DMZ sh vlan + sh vtp status normalement en client <font color="blue">(4 Points)</font><br>
- Voir DHCP laptop utilisateur <font color="blue">(4 Points)</font><br>



<br><br>';     }   ?>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



