<h3>Multi Area OSPF</h3>

<p>Pour une efficacité et une évolutivité supérieures, le protocole OSPF prend en charge le routage hiérarchique à l'aide de zones. Une zone OSPF est un groupe de routeurs qui partagent les mêmes informations d'état de liens dans leurs LSDB. Le protocole OSPF peut être implémenté de deux manières différentes:</p>

OSPF à zone unique - Tous les routeurs sont dans une zone. La meilleure pratique consiste à utiliser la zone 0. <br><br>

OSPF à zone plusieurs - le protocole OSPF est mis en œuvre à l'aide de plusieurs zones, de façon hiérarchique. Toutes les zones doivent se connecter à la zone de réseau fédérateur (zone 0). Les routeurs qui relient les zones entre elles sont des routeurs ABR (Area Border Router).<br><br>



<p>When configuring multi-area OSPF, one area must be called area 0, referred to as the <font color="red">backbone area</font>. All other areas must connect to area 0.</p>


<font color="blue">Internal Router</font> An internal router is any router with all of its interfaces included as members of the same area<br>

<p><font color="blue">Area Border Router (ABR)</font></p>

<font color="blue">Autonomous System Boundary Router (ASBR)</font>An autonomous system boundary router (ASBR) is an OSPF router with at least one interface connected to an external network or different AS


<p>A network is considered external if it’s either running a routing protocol other than OSPF</p>

<hr>
R0#sh ip ospf border-routers 