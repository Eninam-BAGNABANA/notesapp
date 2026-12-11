<h3>Internet Protocol version 4 (IPv4)</h3>

IPv4 is the network protocol used on the internet and local area networks (LANs). 
To ensure that you can understand and troubleshoot network communication, it is essential that you understand how to implement IPv4<br>

<h4>Overview of IPv4 settings</h4>
<p>To configure network connectivity, you must be familiar with IPv4 addresses and how they work. Computers can communicate only when they identify each other. 
When you assign a unique IPv4 address to each networked computer, the IPv4 address identifies the computer to the other computers on the network. 
That IPv4 address, combined with the subnet mask, identifies the computer’s location on the network, just as the combination of a number and a street name identify the location of a house.</p>


<b>Components of an IPv4 address</b><br>
IPv4 uses 32-bit addresses. This implies that if you view an IPv4 address in its binary format, it has 32 characters,<br><br>


<h4>General Network IP Classes</h4>
<br><br>
<table>
  
  <tr> 
  	<td><img src="/data/network/FUND/addressing/IPv4/ip-classes.jpg"></td> 
  	<td><img src="/data/network/FUND/addressing/IPv4/Classes.png"> </td>
  </tr>
  
</table>


<b>Usable Network IP Classes</b><br>
<img src="/data/network/FUND/addressing/IPv4/usuable-ip.jpg"><br><br>


<b>Private IP (Intranet)</b><br>
Ce sont des adresses non routables sur le réseau internet donc utilisées pour les réseaux privés<br>

<img src="/data/network/FUND/addressing/IPv4/private-ip.jpg"><br><br>




<h4>Special or reserved IP</h4>
<font color="blue">0.0.0.0</font>  is reserved. Adresse non encore connue; est utilisée par une machine pour connaître sa propre adresse IP au démarrage.<br><br>

<font color="blue">127.0.0.0</font> est une adresse de classe A particulière. Cette adresse n’est  pas routable sur un réseau. 
Elles sont réservées pour un usage interne d’adresses IP. On l’appelle aussi interface loopback (interface de bouclage).<br><br>

<font color="blue">255.255.255.255 (FF.FF.FF.FF)</font>: adresse de diffusion (broadcast)
Désigne toutes les machines du réseau auquel appartient l'ordinateur qui utilise cette adresse. L'avantage par rapport à l'adresse précédente est que l'émetteur n'est pas obligé de connaître l'adresse du réseau auquel il appartient.<br><br>

<font color="blue">Class D</font> : Are reserved for multicast (diffusion ciblee pour plusieurs hotes)<br><br>

<font color="blue">Class E</font> : Are reserved for Science research<br><br>


