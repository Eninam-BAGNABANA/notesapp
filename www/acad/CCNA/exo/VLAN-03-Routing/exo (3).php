
<h3>Exercice  : Routage Inter VLAN</h3>

 


VLAN 2
A : 192.168.0.1
B : 192.168.0.2

VLAN 3
C : 192.168.1.1
D : 192.168.1.2

Questions
Affectez les ports f0/1 à f0/9 au vlan 2
Affectez les ports f0/11 à f0/24 au vlan 2
Faire l’adressage des machines en choisissant comme passerelle la 3ème adresse pour chaque réseau
4   Configurer le switch et le routeur pour assurer le routage inter vlans

Router(config)#int f0/1
Router(config-if)#no shutdown
Router(config-if)#int f0/1.2
Router(config-subif)#encapsulation dot1q 2
Router(config-subif)#ip address 192.168.0.3 255.255.255.0
Router(config-subif)#int f0/1.3
Router(config-subif)#encapsulation dot1q 3
Router(config-subif)#ip address 192.168.1.3 255.255.255.0
Switch(config)#int f0/10
Switch(config-if)#switchport mode trunk





Exercice d’application 2 : Trunk

 
En vous basant sur cette topologie
Complétez le tableau suivant par oui ou non
Switch 1	Switch 2	Trunk
access	access	
access	dynamic auto	
access	dynamic desirable	
access	trunk	
dynamic auto	dynamic auto	
dynamic auto	dynamic desirable	
dynamic desirable	dynamic desirable	
trunk 	dynamic auto	
trunk	dynamic desirable	
trunk	trunk	

