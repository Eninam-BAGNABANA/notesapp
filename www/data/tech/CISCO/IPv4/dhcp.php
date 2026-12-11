<h3>DHCP: Dynamic Host Configuration Protocol</h3>



<h4>Configuration Steps</h4>
<ol>

<li>Activate DHCP server . Activated by default on routers<br>
<text ID="cmd">LAB(config)# service dhcp</text>  <br><br>

<li>Addresses exclusion<br> 
<text ID="cmd">LAB(config)# ip dhcp excluded-address <i>IP</i></text> <br><br>    

<li>Create a DHCP pool<br>  
<text ID="cmd">LAB(config)# ip dhcp pool <i>pool_name</i></text>   <br><br>

<li>Define pool network or IP marge<br>
<text ID="cmd">LAB(dhcp-config)# network <i>Net_IP</i>  <i>net_mask</i></text> <br><br>

<li>Set gateway<br>
<text ID="cmd">LAB(dhcp-config)# default-router <i>pool gateway IP</i></text><br><br>

<li>Set DNS<br>
<text ID="cmd">LAB(dhcp-config)# dns-server <i>dns_server_IP</i></text><br>
<text ID="cmd">LAB(dhcp-config)# netbios-name-server <i>netbios server IP</i></text><br>
<text ID="cmd">LAB(dhcp-config)# domain-name <i>domain_name</i></text><br><br>

<li>Lease time<br>
<text ID="cmd">LAB(dhcp-config)# lease <i>duree_du_bail</i></text> <br>


</ol>

<h4>Addresses exclusion</h4>
<p>exclude reserved IPs for servers printers and specific machines</p>

<font color="blue">LAB(config)# ip dhcp excluded-address <i>IP</i></font>   exclude reserved IPs.<br>
<font color="blue">LAB(config)# ip dhcp excluded-address <i>first IP</i>  <i>last IP</i></font> for a marge of IPs<br>
<font color="blue">LAB(config)# ip dhcp excluded-address <i>IP1</i> <i>IP2</i> …  <i>IPn</i></font> for many IP of same pool<br>


<h4>DHCP Relay</h4>
<p>Un routeur connecte a des réseaux peut relayer leurs adressages DHCP a un routeur ou un serveur DHCP distant</p>

<font color="blue">interface <i>port</i></font> port connecte au reseau client dhcp<br>
<font color="blue">ip helper-address <i>DHCP server IP</i></font>  all dhcp queries come on this interface will be redirect on DHCP server. This router serves as DHCP relay<br><br>
 
Attribute an fix IP address to a machine in DHCP context<br>
ip dhcp pool PCpoolname<br>
host IP mask<br>
hardware-address MAC @<br>
NB: for mac @ cisco write 4 characters then a point like that bcee.7bc2.5b4f<br><br>


ip dhcp pool PC1<br>
host IP mask<br>
hardware-address bcee.7bc2.5b4f<br>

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



<p>ip dhcp excluded-address : exclusion des adresses qu’on peut utiliser statiquement 192.168.1.1  a 192.168.1.10</p>




