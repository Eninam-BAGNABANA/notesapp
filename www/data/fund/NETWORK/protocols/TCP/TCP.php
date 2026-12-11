<h3>Transmission Control Protocol (TCP)</h3>

orienté connexion



<p>TCP est un protocole fiable, orienté connexion, qui permet l'acheminement sans erreur de paquets issus d'une machine d'un internet à une autre machine du même internet. Son rôle est de fragmenter le message à transmettre de manière à pouvoir le faire passer sur la couche internet. A l'inverse, sur la machine destination, TCP replace dans l'ordre les fragments transmis sur la couche internet pour reconstruire le message initial. TCP s'occupe également du contrôle de flux de la connexion</p>



TCP est un protocole orienté connexion, c'est-à-dire qu’il associe au transport des informations la
notion de qualité en offrant les services suivants :


<font color="green">
<ul>
<li> Fiabilité
<li> Division des messages sortants en segments
<li> Ré assemblage des messages au niveau du destinataire
<li> Ré envoi de toute donnée non reçue
</ul></font>


<img src="/DATA/NETWORK/FUND/Protocols/TCP/TCP-segment.jpg"><br>

<table>
	
	<tr> 
		<td valign="top"><img src="/DATA/NETWORK/FUND/Protocols/TCP/TCP-connection-open.jpg"></td>  
		<td valign="top"><img src="/DATA/NETWORK/FUND/Protocols/TCP/TCP-connection-close.jpg"></td>  
	 </tr>
</table>