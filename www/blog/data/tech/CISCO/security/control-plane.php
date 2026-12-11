<h3>Control Plane</h3>

<h4>OSPF Securisation</h4>
LAB-R1(config)#int s0/0/0<br>
LAB-R1(config-if)#ip address 192.168.1.1 255.255.255.0<br>
LAB-R1(config-if)#no shut<br><br>

LAB-R1(config-if)#router ospf 1<br>
LAB-R1(config-router)#network 192.168.1.0 0.0.0.255 area 0<br><br>

LAB-R2(config)#int s0/0/0<br>
LAB-R2(config-if)#ip address 192.168.1.2 255.255.255.0<br>
LAB-R2(config-if)#no shut<br><br>

LAB-R2(config-if)#router ospf 1<br>
LAB-R2(config-router)#network 192.168.1.0 0.0.0.255 area 0<br><br>


Sans Sécurisation un intermédiaire peut insérer son routeur et accéder aux informations de routage<br><br>




LAB-R1(config)#int s0/0/0<br>
LAB-R1(config-if)#ip ospf authentication<br>
LAB-R1(config-if)#ip ospf authentication-key labospf<br><br>


LAB-R2(config)#int s0/0/0<br>
LAB-R2(config-if)#ip ospf authentication<br>
LAB-R2(config-if)#ip ospf authentication-key labospf<br>

Si un pirate capture le paquet  il peut lire le mot de passe en clair<br>
Nous allons mainan crypter le traffic avec le MD5<br><br>

LAB-R1(config)#int s0/0/0<br>
LAB-R1(config-if)#no ip ospf authentication<br>
LAB-R1(config-if)#no ip ospf authentication-key labospf<br>
LAB-R1(config-if)#ip ospf authentication message-digest<br>
LAB-R1(config-if)#ip ospf message-digest-key 1 md5 labospf<br><br>


LAB-R2(config)#int s0/0/0<br>
LAB-R2(config-if)#no ip ospf authentication<br>
LAB-R2(config-if)#no ip ospf authentication-key labospf<br>
LAB-R2(config-if)#ip ospf authentication message-digest<br>
LAB-R2(config-if)#ip ospf message-digest-key 1 md5 labospf<br>


<hr><h4>Secure EIGRP</h4>

<font color="blue">EIGRP Configuration</font><br><br>
LAB-R1(config)#router eigrp 5<br>
LAB-R1(config-router)#network 192.168.1.0 0.0.0.255<br><br>

LAB-R2(config)#router eigrp 5<br>
LAB-R2(config-router)#network 192.168.1.0 0.0.0.255<br><br>


<font color="blue">EIGRP Secure Configuration</font><br><br>

<p>Principe: creer un trousseau de clef "ABC" puis creer un ou plusieurs clefs en specifisnt le mot de passe</p>

LAB-R1(config)#key chain ABC<br>
LAB-R1(config-keychain)#key 1<br>
LAB-R1(config-keychain-key)#key-string labeigrp<br>
LAB-R1(config-keychain-key)#int s0/0/0<br>
LAB-R1(config-if)#ip authentication mode eigrp 5 md5<br>
LAB-R1(config-if)#ip authentication key-chain eigrp 5 ABC<br><br>


LAB-R2(config)#key chain ABC<br>
LAB-R2(config-keychain)#key 1<br>
LAB-R2(config-keychain-key)#key-string labeigrp<br>
LAB-R2(config-keychain-key)#int s0/0/0<br>
LAB-R2(config-if)#ip authentication mode eigrp 5 md5<br>
LAB-R2(config-if)#ip authentication key-chain eigrp 5 ABC<br>
