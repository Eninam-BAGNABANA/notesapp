<h3>CISCO IOS Zone based Firewall</h3>
Principe: Faire marcher un routeur comme si c etait un firewall

Communication entre 2 zones par defaut non autorisee
communication intra zone autorisee
2 interfaces n appartanant pas a des zones communiquent

self-zone. Tout traffic allant vers le routeur lui meme
lorquon configure des zones le self zone s'active automatiquement

Si une interface n appartient a aucune zone  elle ne pourra jamais communiquer avec les interfaces appartenent a des zones quelque soit la configuration



LAB-Router(config)#int f0/0<br>
LAB-Router(config-if)#ip address 192.168.1.1 255.255.255.0<br>
LAB-Router(config-if)#no shut<br><br>

LAB-Router(config-if)#int f0/1<br>
LAB-Router(config-if)#ip address 172.16.0.1 255.255.255.0<br>
LAB-Router(config-if)#no shut<br><br>

LAB-Router(config-if)#int eth0/0/0<br>
LAB-Router(config-if)#ip address 10.0.0.1 255.255.255.252<br>
LAB-Router(config-if)#no shut<br>

<hr>
On router<br>
no ip routing // desactive le routage <br>
ip default-gateway 192.168.1.1 //configure le gateway<br>
<hr>


<h4>Zones Configuration</h4>
LAB-Router(config)#zone security INSIDE<br>
LAB-Router(config-sec-zone)#zone security DMZ<br>
LAB-Router(config-sec-zone)#zone security OUTSIDE<br><br>


LAB-Router(config-sec-zone)#int f0/0<br>
LAB-Router(config-if)#zone-member security INSIDE<br>
LAB-Router(config-if)#int f0/1<br>
LAB-Router(config-if)#zone-member security DMZ<br>
LAB-Router(config-if)#int Eth0/0/0<br>
LAB-Router(config-if)#zone-member security OUTSIDE<br>

<hr><h4>Autoriser tout traffic INSIDE vers OUTSIDE</h4>

3 types de politiques
inspect (laisser passer les paquets retour)<br>
pass (laisser passer les paquets mais pas de retour)<br>
drop<br><br>

<font color="red">1ere etape : identification du traffic (se fait avec class-map)</font><br>

LAB-Router(config)#access-list 101 permit ip any any<br>
LAB-Router(config)#class-map type inspect match-all INSIDE-OUTSIDE-CLASS<br>
LAB-Router(config-cmap)#match access-group 101<br><br>

<font color="red">2 eme etape : Appliquer une politique au class-map</font><br>

LAB-Router(config-cmap)#policy-map type inspect INSIDE-OUTSIDE-POL<br>
LAB-Router(config-pmap)#class type inspect INSIDE-OUTSIDE-CLASS<br>
LAB-Router(config-pmap-c)#<br>
LAB-Router(config-pmap-c)#inspect<br>
%No specific protocol configured in class INSIDE-OUTSIDE-CLASS for inspection. All protocols will be inspected<br>

<hr><font color="red">Match options</font><br>
<font color="blue">LAB-Router(config-cmap)#match access-group 101</font> // autoriser la regle definie dans l'access list<br>
<font color="blue">LAB-Router(config-cmap)#match protocol icmp</font> // autoriser les paquets icmp<br>
<font color="blue">LAB-Router(config-cmap)#match protocol http</font> // autoriser les paquets http<br>
<hr>


<font color="red">3 eme etape : mettre en oeuvre le policy-map sur la paire de zone</font><br>
LAB-Router(config)#zone-pair security INSIDE-OUTSIDE source INSIDE destination OUTSIDE<br>
LAB-Router(config-sec-zone-pair)#service-policy type inspect INSIDE-OUTSIDE-POL<br>


<hr><h4>Autoriser le traffic web securise et le traffic ping de OUTSIDE vers DMZ</h4>

match-any: pour prendre en compte n'importe quel match<br>
match-all: ameme le paquet a respecter les criteres de  tous les matchs configures (tous a la fois )<br><br>

LAB-Router(config)#class-map type inspect match-any OUTSIDE-DMZ-CLASS<br>
LAB-Router(config-cmap)#match protocol https<br>
LAB-Router(config-cmap)#match protocol icmp<br>
LAB-Router(config-cmap)#policy-map type inspect OUTSIDE-DMZ-POL<br>
LAB-Router(config-pmap)#class type inspect OUTSIDE-DMZ-CLASS<br>
LAB-Router(config-pmap-c)#inspect<br>
LAB-Router(config-pmap-c)#zone-pair security OUTSIDE-DMZ source OUTSIDE destination DMZ<br>
LAB-Router(config-sec-zone-pair)#service-policy type inspect OUTSIDE-DMZ-POL<br>


ip http server // Activate http server
ip http secure-server // activate https server


<hr><h4>Interdire tout traffic de OUTSIDE vers Self-Zone</h4>


LAB-Router(config)#access-list 100 permit ip any any<br>
LAB-Router(config)#class-map type inspect match-all OUTSIDE-SELF-CLASS<br>
LAB-Router(config-cmap)#match access-group 100<br>
LAB-Router(config-cmap)#policy-map type inspect OUTSIDE-SELF-POL<br>
LAB-Router(config-pmap)#class type inspect OUTSIDE-SELF-CLASS<br>
LAB-Router(config-pmap-c)#drop log<br>
LAB-Router(config)#zone-pair security OUTSIDE-SELF source OUTSIDE destination self<br>
LAB-Router(config-sec-zone-pair)#service-policy type inspect OUTSIDE-SELF-POL<br>
LAB-Router(config-sec-zone-pair)#<br><br>


drop: Interdiction du traffic<br>
drop log:  Interdiction du traffic + envoi d'un log // (n'a pas marche dans packet tracer)<br>