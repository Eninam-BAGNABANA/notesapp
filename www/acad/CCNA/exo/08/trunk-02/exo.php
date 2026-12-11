<h3>Exercise: Trunk</h3>

vlan 10: 192.168.1.0  INGENIEURS
vlan 20: 192.168.2.0  TECHNICIENS
vlan 30: 192.168.3.0  COMMERCIAUX
enable secret : lab


S1: 1 er etage
S2 2eme etage

Part I:
Faire communiquer les machines d'un meme vlan se trouvant sur 2 switchs differents


LAB-S1(config)#int f0/4
LAB-S1(config-if)#switchport access vlan 10
LAB-S1(config-if)#int f0/5
LAB-S1(config-if)#switchport access vlan 20
LAB-S1(config-if)#int f0/6
LAB-S1(config-if)#switchport access vlan 30

LAB-S2(config)#int f0/4
LAB-S2(config-if)#switchport access vlan 10
LAB-S2(config-if)#int f0/5
LAB-S2(config-if)#switchport access vlan 20
LAB-S2(config-if)#int f0/6
LAB-S2(config-if)#switchport access vlan 30


Part II:
Faire communiquer les machines d'un meme vlan se trouvant sur 2 switchs differents en utilisant DTP

LAB-S1(config)#int f0/4
LAB-S1(config-if)#switchport mode trunk



LAB-S1#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/5, Fa0/6, Fa0/7, Fa0/8
                                                Fa0/9, Fa0/10, Fa0/11, Fa0/12
                                                Fa0/13, Fa0/14, Fa0/15, Fa0/16
                                                Fa0/17, Fa0/18, Fa0/19, Fa0/20
                                                Fa0/21, Fa0/22, Fa0/23, Fa0/24
                                                Gig0/1, Gig0/2
10   INGENIEURS                       active    Fa0/1
20   TECHNICIENS                      active    Fa0/2
30   COMMERCIAUX                      active    Fa0/3

Rechercher l interface f0/4 (elle ne se trouve pas)