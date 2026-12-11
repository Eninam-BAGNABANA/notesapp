<h3>EtherChannel sous Cisco avec LACP</h3>


<h4>I. Présentation</h4>
LACP n'est pas un protocole proprietaire il peut etre configure sur des equipements d'autres constructeurs.<br>
Rappel concernant LACP :<br>
<p>Le protocole LACP permet la mise en place d’agrégat de liens qui permet de regrouper plusieurs liens physiques en un seul lien logique et ainsi améliorer les performances en termes de bande-passante, de haute disponibilité et de répartition de charge.</p>

LACP signifie Link Aggregation Control Protocol est un protocole de niveau 2 qui a pour référence IEEE « 802.3ad« .<br>
Il existe une alternative au protocole LACP par l’intermédiaire du protocole PAgP qui est un protocole propriétaire Cisco.<br><br>

<h4>II. Conditions requises</h4>
<p>Pour la mise en place de l’EtherChannel sous Cisco, les conditions suivantes doivent être respectées :</p>

<font color="green">
•	Support de l’EtherChannel sur les interfaces de l’équipement<br>
•	Même mode duplex (full duplex / half duplex)<br>
•	Même vitesse<br>
•	La plage de VLANs autorisés doit être la même des deux côtés sinon l’EtherChannel passera en mode Desirable.<br><br>
</font>

<h4>III. Architecture</h4>
Voici l’architecture mise en place dans cet exemple :<br>
<img src="/DATA/NETWORK/cisco/switching/LACP/lacp1.png"><br><br>


On partira du principe où sur chaque switch, ce sont les ports fastEthernet 0/1 et 0/2 qui sont utilisés pour l’agrégation.<br>
Pour la réalisation de cet exemple, j’utiliserais le logiciel Cisco Packet Tracer.<br>

<h4>IV. Configuration des switchs</h4>
La procédure de configuration des switchs est identique, il faudra saisir le jeu de commandes suivant sur les deux switchs :<br>
# Passage en mode configuration<br>
<font color="blue">Sw1#configure terminal</font><br><br>

# Sélectionner la plage d'interfaces<br>
<font color="blue">Sw1(config)#interface range fastEthernet 0/1 - 2</font><br><br>

# Création d'un groupe EtherChannel n°1 avec le protocole LACP (mode active)<br>
<font color="blue">Sw1(config-if-range)#channel-group 1 mode active</font><br><br>

Creating a port-channel interface Port-channel 1<br>
<font color="blue">Sw1(config-if-range)#exit</font><br><br>

# Accès au paramétrage du port-channel créé<br>
<font color="blue">Sw1(config)#interface port-channel 1</font><br><br>

# Passer le port-channel en mode trunk pour pouvoir faire passer plusieurs VLANs<br>
<font color="blue">Sw1(config-if)#switchport mode trunk</font><br><br>



<p>Note : A la place du mode « active » il est possible d’indiquer le mode « passive » pour le second switch, il sera alors en attente que le switch à l’autre extrémité lui envoie un signal lui indiqué qu’il est actif en LACP. Pour que l’EtherChannel fonctionne avec LACP, il faut être active/active ou active/passive.
Si vous souhaitez ajouter explicitement la liste des VLANs autorisés :</p>

# VLANs autorisés (exemple VLAN 10 et VLAN 20) - OPTIONNEL<br>
<font color="blue">Sw1(config-if)#switchport trunk allowed vlan 10,20</font><br><br>

Et indiquer un VLAN natif :<br>
# VLANs natif - OPTIONNEL<br>
<font color="blue">Sw1(config-if)#switchport trunk native vlan 99</font><br>
Lors de la création du groupe de ports pour l’EtherChannel, les interfaces concernées seront redémarrées :<br>
%LINEPROTO-5-UPDOWN: Line protocol on Interface FastEthernet0/1, changed state to down<br>
%LINEPROTO-5-UPDOWN: Line protocol on Interface FastEthernet0/1, changed state to up<br>
%LINEPROTO-5-UPDOWN: Line protocol on Interface FastEthernet0/2, changed state to down<br>
%LINEPROTO-5-UPDOWN: Line protocol on Interface FastEthernet0/2, changed state to up<br>
Pour visualiser l’état des différents channel-group configurés, utilisez la commande suivante :<br>
<font color="blue">show etherchannel</font><br>


<img src="/DATA/NETWORK/cisco/switching/LACP/lacp2.png"><br>

L’EtherChannel est désormais opérationnel entre les deux commutateurs Cisco.<br>
