<h3>Access Control Lists (ACL)</h3>

<h4>Commandes principales</h4><br>

Il existe 3 principales commandes

<ul>
<li>deny : pour bloquer un traffic<br>
<li>Permit : pour autoriser un traffic<br>
<li>remark : Comment the list
</ul>


<h4>Types of ACL</h4>

<ul>
<li>Standard ACL <br>
<li>Extended ACL<br>
<li>Named ACL<br>
</ul>


<img src="/DATA/NETWORK/cisco/security/ACL/acl.jpg"><br><br>


<h4>Paramètres d’analyse</h4>

<ul>
<li>Source IP address
<li>Destination IP address
<li>Source port
<li>Destination port
<li>Protocol
</ul>

<h4>Configuration Steps</h4>

<ol>
<li>Establish rules list
<li>Apply list on Router interface
</ol>

NB:<br>
■ N'inversez pas les étapes. Vous risquez de bloquer tout les autres traffics juste après la première règle<br>
■ L'exécution des règles de la liste est chronologique la 1<sup>ère</sup> règle est prioritaire<br>
■ Annuler une règle vous amène à annuler toute la liste et recommencer<br>
■ Tenir compte de tous les traffics possibles<br>


<h4>List Establishing</h4>

<font color="blue">LAB-R2(config)#access-list ?</font><br>
  <1-99>     IP standard access list<br>
  <100-199>  IP extended access list<br><br>

<font color="blue">LAB-R2(config)#access-list 100 ?</font><br>
  deny    Specify packets to reject<br>
  permit  Specify packets to forward<br>
  remark  Access list entry comment<br><br>


LAB-R2(config)#access-list 100 remark MA LISTE POUR SECURISER<br><br>


<font color="blue">LAB-R2(config)#access-list 100 permit ?</font><br>
  ahp    Authentication Header Protocol<br>
  eigrp  Cisco's EIGRP routing protocol<br>
  esp    Encapsulation Security Payload<br>
  gre    Cisco's GRE tunneling<br>
  icmp   Internet Control Message Protocol<br>
  ip     Any Internet Protocol<br>
  ospf   OSPF routing protocol<br>
  tcp    Transmission Control Protocol<br>
  udp    User Datagram Protocol<br><br>


  <font color="red">Source and Destination</font><br>
  <font color="blue">Network</font>: <i>Network-IP</i> <i>wildcard-mask</i><br>
  <font color="blue">Host</font>: host <i>host-IP</i><br><br>

  NB: "<font color="blue">any</font>" term used for any host or network



<h4>Interfaces Configuration</h4>
<font color="blue">in</font> : Paquets arrivant sur l'interface<br>
<font color="blue">out</font> : Paquets recus par transfert d'une autre interface et quittant l'interface pour un Hôte<br><br>

<font color="blue">ip access-group</font> : Interfaces (Physical, vlan, loopback)<br>
<font color="blue">ip access-class</font> : line VTY<br>



<h4>Commands</h4>

R2>sh access-lists