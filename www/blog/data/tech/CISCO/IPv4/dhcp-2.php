<h3>DHCP: Dynamic Host Configuration Protocol</h3>



<h4>Configuration Steps</h4>
<font color="blue">LAB(config)# service dhcp</font>  activate DHCP server .by default it is activated on routers<br>
<font color="blue">LAB(config)# ip dhcp excluded-address <i>IP</i></font> <br>  
<font color="blue">LAB(config)# ip dhcp pool <i>pool_name</i></font>  create a DHCP pool <br>
<font color="blue">LAB(dhcp-config)# network <i>Net IP</i>  <i>net mask</i></font> define pool network or IP marge<br>
<font color="blue">LAB(dhcp-config)# default-router <i>pool gateway IP</i></font><br>
<font color="blue">LAB(dhcp-config)# dns-server <i>dns server IP</i></font><br>
<font color="blue">LAB(dhcp-config)# netbios-name-server <i>netbios server IP</i></font><br>
<font color="blue">LAB(dhcp-config)# domain-name <i>domain name</i></font><br>
<font color="blue">LAB(dhcp-config)# lease <i>duree du bail</i></font> duree du bail<br>




<h4>Addresses exclusion</h4>
<p>exclude reserved IPs for servers printers and specific machines</p>

<font color="blue">ip dhcp excluded-address <i>IP</i></font>   exclude reserved IPs.<br>
<font color="blue">ip dhcp excluded-address <i>first IP</i>  <i>last IP</i></font> for a marge of IPs<br>
<font color="blue">ip dhcp excluded-address <i>IP1</i> <i>IP2</i> …  <i>IPn</i></font> for many IP of same pool<br>


<h4>DHCP Relay</h4>
<p>Un routeur connecte a des réseaux peut relayer leurs adressages DHCP a un routeur ou un serveur DHCP distant</p>

<font color="blue">interface <i>port</i></font> port connecte au reseau client dhcp<br>
<font color="blue">ip helper-address <i>DHCP server IP</i></font>  all dhcp queries come on this interface will be redirect on DHCP server. This router serves as DHCP relay<br><br>
 
Attribute an fix IP address to a machine in DHCP context<br>
ip dhcp pool PCpoolname<br>
host IP mask<br>
hardware-address MAC @<br>
NB: for mac @ cisco write 4 characters then a point like that bcee.7bc2.5b4f<br>


	ip dhcp pool PC1<br>
	host IP mask<br>
	hardware-address bcee.7bc2.5b4f<br>

NB :for mac address, CISCO write 4 characters and then a dot
Router reserves this IP for PC1<br>




<h4>Duree du bail d’adresse</h4>
<font color="blue">lease duree du bail</font> by default it is one day<br>
<font color="blue">lease infinite</font> no limit<br>
<font color="blue">lease days hours minutes</font><br>


<h4>Configure an router interface to be DHCP client</h4>
<font color="blue">int interface</font><br>
<font color="blue">no ip address</font><br>
<font color="blue">ip address dhcp</font><br>

<h4>Dépannage du protocole DHCP</h4>
<font color="blue">debug ip dhcp server events</font> vérifier régulièrement si les périodes d’utilisation ont expiré. S’affichent également les processus des adresses renvoyées et des adresses allouées

<h4>Verifying DHCP on Cisco IOS</h4>
<font color="blue">LAB# show ip dhcp binding</font> show attributed addresses. Lists state information about each IP address currently leased to a client.<br><br>
<font color="blue">LAB# show ip dhcp server statistics</font> fournir les nombres de messages DHCP envoyés et reçus. Lists DHCP server statistics—a lot of them!<br><br>
<font color="blue">show ip dhcp pool <i>poolname</i></font> Lists the configured range of IP addresses, plus statistics for the number of currently leased addresses and the high watermark for leases from each pool.<br><br>
<font color="blue">LAB# show ip dhcp conflict</font> If someone statically configures an IP address on a LAN and the DHCP server hands out that same address, you’ll end up with a duplicate address. This isn’t good, which is why this command is so helpful!

<h4>Configure router to be DHCP Server</h4>

<font color="blue">enable</font><br>
<font color="blue">configure terminal</font><br><br>

<font color="blue">ip address 192.168.1.1 255.255.255.0</font><br>
<font color="blue">ip dhcp excluded-address 192.168.1.1 192.168.1.10</font> <br><br>

<font color="blue">ip dhcp pool networkname</font><br>
<font color="blue">network 192.168.1.0 255.255.255.0</font><br>
<font color="blue">default-router 192.168.1.1</font><br>
<font color="blue">dns-server 8.8.8.8</font><br>
<font color="blue">dns-server 4.2.2.2</font><br>

<p>ip dhcp excluded-address : exclusion des adresses qu’on peut utiliser statiquement 192.168.1.1  a 192.168.1.10</p>

<h4>Configure switch to be DHCP Server</h4>

<font color="blue">enable</font><br>
<font color="blue">configure terminal</font><br>

<font color="blue">ip dhcp excluded-address 192.168.2.10 (router interface IP)</font><br>
<font color="blue">ip dhcp excluded-address 192.168.2.50 (vlan IP)</font><br><br>

<font color="blue">ip dhcp pool networkname</font><br>
<font color="blue">dns-server 8.8.8.8</font><br>
<font color="blue">dns-server 4.2.2.2</font><br>
<font color="blue">network 192.168.2.0 255.255.255.0</font><br>
<font color="blue">default-router 192.168.2.10</font><br><br>

<font color="blue">int vlan1</font><br>
<font color="blue">no shu</font><br>
<font color="blue">ip address 192.168.2.50 255.255.255.0</font><br>


Configuration du DHCP

service dhcp  activate DHCP server .by default it is activated on routers
ip dhcp excluded-address IP   
ip dhcp pool pool_name  create a DHCP pool 
network Net IP  net mask define pool network or IP marge
default-router pool gateway IP
dns-server dns server IP
netbios-name-server netbios server IP
domain-name domain name
lease duree du bail


Configuration du DHCP

show ip dhcp binding show attributed addresses
Show ip dhcp server statistics fournir les nombres de messages DHCP envoyés et reçus


Exclusion d’adresses

ip dhcp excluded-address IP   exclude reserved IPs.ip dhcp excluded-address first-IP  last-IP for a marge of Ipsip dhcp excluded-address IP1 IP2 …  IPn for many IP of same pool


Relais DHCP

Un routeur connecté a des réseaux peut relayer leurs adressages DHCP a un routeur ou un serveur DHCP distant
 
interface port port connecté au réseau client dhcp
ip helper-address DHCP server IP  all dhcp queries come on this interface will be redirect on DHCP server. This router serves as DHCP relay


Durée du bail DHCP

lease duree du bail by default it is one day
lease infinite no limit
lease days hours minutes


Configuration d’une interface  du routeur pour être un client DHCP

int interface
no ip address
ip address dhcp



Configuration du DHCP

service dhcp  activate DHCP server .by default it is activated on routers
ip dhcp excluded-address IP   
ip dhcp pool pool_name  create a DHCP pool 
network Net IP  net mask define pool network or IP marge
default-router pool gateway IP
dns-server dns server IP
netbios-name-server netbios server IP
domain-name domain name
lease duree du bail


Configuration du DHCP

show ip dhcp binding show attributed addresses
Show ip dhcp server statistics fournir les nombres de messages DHCP envoyés et reçus


Exclusion d’adresses

ip dhcp excluded-address IP   exclude reserved IPs.ip dhcp excluded-address first-IP  last-IP for a marge of Ipsip dhcp excluded-address IP1 IP2 …  IPn for many IP of same pool


Relais DHCP

Un routeur connecté a des réseaux peut relayer leurs adressages DHCP a un routeur ou un serveur DHCP distant

interface port port connecté au réseau client dhcp
ip helper-address DHCP server IP  all dhcp queries come on this interface will be redirect on DHCP server. This router serves as DHCP relay


Durée du bail DHCP

lease duree du bail by default it is one day
lease infinite no limit
lease days hours minutes


Configuration d’une interface  du routeur pour être un client DHCP

int interface
no ip address
ip address dhcp


<h3>DHCP: Dynamic Host Configuration Protocol</h3>



<h4>Configuration Steps</h4>
<font color="blue">LAB(config)# service dhcp</font>  activate DHCP server .by default it is activated on routers<br>
<font color="blue">LAB(config)# ip dhcp excluded-address <i>IP</i></font> <br>  
<font color="blue">LAB(config)# ip dhcp pool <i>pool_name</i></font>  create a DHCP pool <br>
<font color="blue">LAB(dhcp-config)# network <i>Net IP</i>  <i>net mask</i></font> define pool network or IP marge<br>
<font color="blue">LAB(dhcp-config)# default-router <i>pool gateway IP</i></font><br>
<font color="blue">LAB(dhcp-config)# dns-server <i>dns server IP</i></font><br>
<font color="blue">LAB(dhcp-config)# netbios-name-server <i>netbios server IP</i></font><br>
<font color="blue">LAB(dhcp-config)# domain-name <i>domain name</i></font><br>
<font color="blue">LAB(dhcp-config)# lease <i>duree du bail</i></font> duree du bail<br>




<h4>Addresses exclusion</h4>
<p>exclude reserved IPs for servers printers and specific machines</p>

<font color="blue">ip dhcp excluded-address <i>IP</i></font>   exclude reserved IPs.<br>
<font color="blue">ip dhcp excluded-address <i>first IP</i>  <i>last IP</i></font> for a marge of IPs<br>
<font color="blue">ip dhcp excluded-address <i>IP1</i> <i>IP2</i> …  <i>IPn</i></font> for many IP of same pool<br>


<h4>DHCP Relay</h4>
<p>Un routeur connecte a des réseaux peut relayer leurs adressages DHCP a un routeur ou un serveur DHCP distant</p>

<font color="blue">interface <i>port</i></font> port connecte au reseau client dhcp<br>
<font color="blue">ip helper-address <i>DHCP server IP</i></font>  all dhcp queries come on this interface will be redirect on DHCP server. This router serves as DHCP relay<br><br>
 
Attribute an fix IP address to a machine in DHCP context<br>
ip dhcp pool PCpoolname<br>
host IP mask<br>
hardware-address MAC @<br>
NB: for mac @ cisco write 4 characters then a point like that bcee.7bc2.5b4f<br>


	ip dhcp pool PC1<br>
	host IP mask<br>
	hardware-address bcee.7bc2.5b4f<br>

NB :for mac address, CISCO write 4 characters and then a dot
Router reserves this IP for PC1<br>




<h4>Duree du bail d’adresse</h4>
<font color="blue">lease duree du bail</font> by default it is one day<br>
<font color="blue">lease infinite</font> no limit<br>
<font color="blue">lease days hours minutes</font><br>


<h4>Configure an router interface to be DHCP client</h4>
<font color="blue">int interface</font><br>
<font color="blue">no ip address</font><br>
<font color="blue">ip address dhcp</font><br>

<h4>Dépannage du protocole DHCP</h4>
<font color="blue">debug ip dhcp server events</font> vérifier régulièrement si les périodes d’utilisation ont expiré. S’affichent également les processus des adresses renvoyées et des adresses allouées

<h4>Verifying DHCP on Cisco IOS</h4>
<font color="blue">LAB# show ip dhcp binding</font> show attributed addresses. Lists state information about each IP address currently leased to a client.<br><br>
<font color="blue">LAB# show ip dhcp server statistics</font> fournir les nombres de messages DHCP envoyés et reçus. Lists DHCP server statistics—a lot of them!<br><br>
<font color="blue">show ip dhcp pool <i>poolname</i></font> Lists the configured range of IP addresses, plus statistics for the number of currently leased addresses and the high watermark for leases from each pool.<br><br>
<font color="blue">LAB# show ip dhcp conflict</font> If someone statically configures an IP address on a LAN and the DHCP server hands out that same address, you’ll end up with a duplicate address. This isn’t good, which is why this command is so helpful!

<h4>Configure router to be DHCP Server</h4>

<font color="blue">enable</font><br>
<font color="blue">configure terminal</font><br><br>

<font color="blue">ip address 192.168.1.1 255.255.255.0</font><br>
<font color="blue">ip dhcp excluded-address 192.168.1.1 192.168.1.10</font> <br><br>

<font color="blue">ip dhcp pool networkname</font><br>
<font color="blue">network 192.168.1.0 255.255.255.0</font><br>
<font color="blue">default-router 192.168.1.1</font><br>
<font color="blue">dns-server 8.8.8.8</font><br>
<font color="blue">dns-server 4.2.2.2</font><br>

<p>ip dhcp excluded-address : exclusion des adresses qu’on peut utiliser statiquement 192.168.1.1  a 192.168.1.10</p>

<h4>Configure switch to be DHCP Server</h4>

<font color="blue">enable</font><br>
<font color="blue">configure terminal</font><br>

<font color="blue">ip dhcp excluded-address 192.168.2.10 (router interface IP)</font><br>
<font color="blue">ip dhcp excluded-address 192.168.2.50 (vlan IP)</font><br><br>

<font color="blue">ip dhcp pool networkname</font><br>
<font color="blue">dns-server 8.8.8.8</font><br>
<font color="blue">dns-server 4.2.2.2</font><br>
<font color="blue">network 192.168.2.0 255.255.255.0</font><br>
<font color="blue">default-router 192.168.2.10</font><br><br>

<font color="blue">int vlan1</font><br>
<font color="blue">no shu</font><br>
<font color="blue">ip address 192.168.2.50 255.255.255.0</font><br>


Configuration du DHCP

service dhcp  activate DHCP server .by default it is activated on routers
ip dhcp excluded-address IP   
ip dhcp pool pool_name  create a DHCP pool 
network Net IP  net mask define pool network or IP marge
default-router pool gateway IP
dns-server dns server IP
netbios-name-server netbios server IP
domain-name domain name
lease duree du bail


Configuration du DHCP

show ip dhcp binding show attributed addresses
Show ip dhcp server statistics fournir les nombres de messages DHCP envoyés et reçus


Exclusion d’adresses

ip dhcp excluded-address IP   exclude reserved IPs.ip dhcp excluded-address first-IP  last-IP for a marge of Ipsip dhcp excluded-address IP1 IP2 …  IPn for many IP of same pool


Relais DHCP

Un routeur connecté a des réseaux peut relayer leurs adressages DHCP a un routeur ou un serveur DHCP distant
 
interface port port connecté au réseau client dhcp
ip helper-address DHCP server IP  all dhcp queries come on this interface will be redirect on DHCP server. This router serves as DHCP relay


Durée du bail DHCP

lease duree du bail by default it is one day
lease infinite no limit
lease days hours minutes


Configuration d’une interface  du routeur pour être un client DHCP

int interface
no ip address
ip address dhcp

