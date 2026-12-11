<h3>OSPF Metrics</h3>
<P>OSPF uses a metric referred to as cost. A cost is associated with every outgoing interface
included in an SPF tree. The cost of the entire path is the sum of the costs of the outgoing
interfaces along the path. Because cost is an arbitrary value as defined in RFC 2338, Cisco
had to implement its own method of calculating the cost for each OSPF-enabled interface.</P>

<h4>Formula</h4>

<font color="blue">Coût=bande passante de référence/ bande passante de l'interface</font><BR><BR>

La bande passante de référence par défaut correspond à 10<sup>8</sup> (100,000,000); par conséquent, la formule est la suivante:<BR>
<font color="blue">Coût = 100,000,000 bps/bande passante de l'interface en bps</font><BR>


<p>Cisco uses a simple equation of <font color="red">10<sup>8</sup>/bandwidth</font>, where bandwidth is the configured
bandwidth for the interface. Using this rule, a 100 Mbps Fast Ethernet interface would have a
default OSPF cost of 1 and a 1,000 Mbps Ethernet interface would have a cost of 1.</p>

Example: 100 Mbps Interface
100 000 000/100 Mbps
= 100 000 000/100 000 000 bps
= 1<BR><BR>

<font color="red">Warning</font><br>
La valeur du coût doit être un entier. Si un élément inférieur à un entier est calculé, OSPF arrondit à l'entier le plus proche. <br><br>

Comme la valeur du coût OSPF doit être un nombre entier, les interfaces FastEthernet, Gigabit Ethernet et 10 GigE partagent le même coût.<br><br> 

Pour corriger cette situation, vous pouvez:<br>
■ Réglez la bande passante de référence avec la commande <font color="blue">auto-cost reference-bandwidth</font> sur chaque routeur OSPF.<br>
■ Définissez manuellement la valeur de coût OSPF avec la commande <font color="blue">ip ospf cost</font> sur les interfaces nécessaires.<br>




<h4>Non-Default OSPF Interface Cost Configuration</h4>
<font color="blue">
Corp(config)#int g0/1<BR>
Corp(config-if)#ip ospf cost 10<BR><BR>
</font>

Cost values: 1-65535

<p>Important to note is that this value can be overridden with the ip ospf cost command.
The cost is manipulated by changing the value to a number within the range of 1 to 65,535.
Because the cost is assigned to each link, the value must be changed on the specific interface
you want to change the cost on.</p>


<h4>Default Values</h4>

<table border cols=1>
	<tr>
		<th valign="top" colspan="4">OSPF Metrics</th>
	</tr>
	<tr> 
		<th valign="top">Interface  Type	</th>  
	    <th valign="top">Bandwidth in bits/second</th>  
	    <th valign="top">Bandwidth in bytes/second</th>
	    <th valign="top">OSPF Interface Cost</th>  
    </tr>
	<tr> 
		<td valign="top">Ethernet</td>  
		<td valign="top">1G</td>  
		<td valign="top">128M</td>
		<td valign="top">1</td>    
	</tr>
	<tr> 
		<td valign="top">Ethernet</td>  
		<td valign="top">100M</td>  
		<td valign="top">12.5M</td>
		<td valign="top">10</td>  
	</tr>
	<tr> 
		<td valign="top">Ethernet</td>  
		<td valign="top">10M</td>  
		<td valign="top">1.25M</td>
		<td valign="top">100</td>  
	</tr>
	<tr> 
		<td valign="top">Modem</td>  
		<td valign="top">2M</td>  
		<td valign="top">256K</td>
		<td valign="top">500</td>  
	</tr>
	<tr> 
		<td valign="top">Modem</td>  
		<td valign="top">1M</td>  
		<td valign="top">128K</td>
		<td valign="top">1000</td>  
	</tr>
	<tr> 
		<td valign="top">Modem</td>  
		<td valign="top">500K</td>  
		<td valign="top">62.5K</td>
		<td valign="top">2000</td>  
	</tr>
	<tr> 
		<td valign="top">Modem</td>  
		<td valign="top">250K</td>  
		<td valign="top">31.25K</td>
		<td valign="top">4000</td>  
	</tr>
	<tr> 
		<td valign="top">Modem</td>  
		<td valign="top">125K</td>  
		<td valign="top">15 625</td>
		<td valign="top">8 000</td>  
	</tr>
	<tr> 
		<td valign="top">Modem</td>  
		<td valign="top">62500</td>  
		<td valign="top">7812</td>
		<td valign="top">16000</td>  
	</tr>
	<tr> 
		<td valign="top">Serial</td>  
		<td valign="top">115200</td>  
		<td valign="top">14400</td>
		<td valign="top">10850</td>  
	</tr>
	<tr> 
		<td valign="top">Serial</td>  
		<td valign="top">57600</td>  
		<td valign="top">7200</td>
		<td valign="top">21700</td>  
	</tr>
	<tr> 
		<td valign="top">Serial</td>  
		<td valign="top">38400</td>  
		<td valign="top">4800</td>
		<td valign="top">32550</td>  
	</tr>
	<tr> 
		<td valign="top">Serial</td>  
		<td valign="top">19200</td>  
		<td valign="top">2400</td>
		<td valign="top">61120</td>  
	</tr>
	<tr> 
		<td valign="top">Serial</td>  
		<td valign="top">9600</td>  
		<td valign="top">1200</td>
		<td valign="top">65535</td>  
	</tr>
</table>
                   	                     

<h4>Reference Bandwidth</h4>

<p>Pour aider le protocole OSPF à déterminer le chemin exact, la bande passante de référence doit être remplacée par une valeur supérieure pour prendre en compte les réseaux disposant de liens plus rapides que 100 Mbit/s.</p>


<p>La modification de la bande passante de référence n'affecte pas réellement la capacité de la bande passante sur le lien; en revanche, cela affecte simplement le calcul utilisé pour déterminer la métrique. </p>


<p>Pour ajuster la bande passante de référence, utilisez la command auto-cost reference-bandwidth Mbps en mode de configuration de routeur.
Cette commande doit être configurée sur chaque routeur du domaine OSPF. 
Notez dans la commande que la valeur est exprimée en Mbps; par conséquent, pour ajuster les coûts pour Gigabit Ethernet, utilisez la commande <font color="blue">auto-cost reference-bandwidth 1000</font>. Pour 10 Gigabit Ethernet, utilisez la commande <font color="blue">auto-cost reference-bandwidth 10000</font>.</p>

<p>Pour revenir à la bande passante de référence par défaut, utilisez la commande <font color="blue">auto-cost reference-bandwidth 100</font> .
Une autre option consiste à modifier le coût sur une interface spécifique à l'aide de la commande ip ospf cost cost .</p>


<h4>coût cumulé</h4>

Vérification du coût cumulé pour le chemin d'accès au réseau 10.10.2.0/24:<br><br>
<img src="/DATA/NETWORK/CISCO/Routing/OSPF/Metric-01.png">