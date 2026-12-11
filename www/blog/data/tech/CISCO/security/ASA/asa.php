<h3>Cisco Adaptative Security Appliance (ASA) </h3>

Objectifs : Segmenter des réseaux dignes de confiance<br><br>

Cisco ASA : statefull firewall (pare feu à état)<br>


<h4>Fonctionnement</h4>
<p>Par défaut lorsqu’on lance une requête qui traverse le firewall, il se souvient de l’IP puis autorise le trafic entrant mais si le trafic est initié depuis l’extérieur, l’accès est bloqué.<br>
Chaque interface du firewall a un niveau de sécurité. Les trafics venant d’un niveau de sécurité faible ne vont pas vers un niveau de sécurité plus élevé. Mais l’inverse est possible<br>
Le firewall ne se souvient que des trafics tcp, udp</p>

Il existe 2 méthodes pour autoriser des trafics spécifiques<br>
📌	Access lists<br>
📌	Application inspection<br><br>

<h4>Application inspection</h4>
<font color="blue">class-map inspection_default<br>
match default-inspection-traffic<br>
exit<br>
policy-map global-policy<br>
class inspection_default<br>
inspect icmp<br>
service-policy global_policy global<br><br></font>


ASA-FIREWALL(config)#int vlan 1<br>
ASA-FIREWALL(config-if)#security-level 100<br><br>

<h4>Routing</h4>
route outside 0.0.0.0 0.0.0.0 IP default route<br>
route <i>interface_name</i> <i>netIP</i> <i>mask</i> <i>nexthopeIP</i> static route<br>

<h4>DHCP Configuration</h4>
Configure DHCP server<br>
<font color="blue">dhcpd address <i>firstIP</i>-<i>lastIP</i> <i>interface name</i><br>
dhcpd enable interface name<br></font>





ciscoasa#sh switch vlan

