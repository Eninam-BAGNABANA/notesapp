<h3>Exercise: VLANs</h3>

<img src="/courses/ccna/exo/vlan-01/topo.jpg">
A: 192.168.1.1<br>
B: 192.168.2.1<br>
C: 192.168.1.2<br>
D: 192.168.2.2<br><br>


Depuis A ping C<br>
Depuis A ping B<br>
Depuis B ping D<br><br>

LAB-SW#sh vlan<br>


Creation de vlans<br>
LAB-SW(config)#vlan 10<br>
LAB-SW(config-vlan)#name INGENIEURS<br>
LAB-SW(config-vlan)#vlan 20<br>
LAB-SW(config-vlan)#name TECHNICIENS<br>



LAB-SW#sh vlan<br>


AJOUT des interfaces dans leurs VLANs<br>

LAB-SW(config)#int range f0/1 - 2<br>
LAB-SW(config-if-range)#switchport access vlan 10<br>
LAB-SW(config-if-range)#int range f0/3-4<br>
LAB-SW(config-if-range)#switchport access vlan 20<br><br>

LAB-SW#sh vlan<br>


Creation d'un vlan en y ajoutant des interfaces<br>

LAB-SW(config-if-range)#switchport access vlan 50<br>
% Access VLAN does not exist. Creating vlan 50<br>


Delete VLAN<br>
LAB-SW(config)#vlan 2<br>
LAB-SW(config-vlan)#exit<br>
LAB-SW(config)#no vlan 2<br>