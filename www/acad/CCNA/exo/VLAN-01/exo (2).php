<h3>Exercise: VLANs</h3>

<img src="/learning/exo/ccna/vlan-01/topo.jpg">
A: 192.168.1.1
B: 192.168.2.1
C: 192.168.1.2
D: 192.168.2.2


Depuis A ping C
Depuis A ping B
Depuis B ping D

LAB-SW#sh vlan


Creation de vlans
LAB-SW(config)#vlan 10<br>
LAB-SW(config-vlan)#name INGENIEURS<br>
LAB-SW(config-vlan)#vlan 20<br>
LAB-SW(config-vlan)#name TECHNICIENS<br>



LAB-SW#sh vlan


AJOUT des interfaces dans leurs VLANs

LAB-SW(config)#int range f0/1 - 2
LAB-SW(config-if-range)#switchport access vlan 10
LAB-SW(config-if-range)#int range f0/3-4
LAB-SW(config-if-range)#switchport access vlan 20

LAB-SW#sh vlan


Creation d'un vlan en y ajoutant des interfaces

LAB-SW(config-if-range)#switchport access vlan 50
% Access VLAN does not exist. Creating vlan 50


Delete VLAN
LAB-SW(config)#vlan 2
LAB-SW(config-vlan)#exit
LAB-SW(config)#no vlan 2