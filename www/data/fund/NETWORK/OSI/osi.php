<h3>Open System Interconnection Model (OSI)</h3>

<p>You can think of a networking model as you think of a set of architectural plans for building a house. A lot of different people
work on building your house, such as framers, electricians, bricklayers, painters, and so on. The blueprint helps ensure that all
the different pieces of the house work together as a whole. Similarly, the people who make networking products, and the
people who use those products to build their own computer networks, follow a particular networking model. That networking
model defines rules about how each part of the network should work, as well as how the parts should work together, so that
the entire network functions correctly.</p>



<h4>Avantages des modèles de référence</h4>
<p>Le modèle OSI est hiérarchique et de nombreux avantages peuvent être appliqués à n'importe quel modèle en couches, mais comme je l'ai dit, l'objectif principal du modèle OSI est de permettre l'interopérabilité des différents réseaux de fournisseurs.</p>

Voici une liste des avantages les plus importants de l'utilisation du modèle en couches OSI:<br><br>
<font color="green">
• Il divise le processus de communication réseau en composants plus petits et plus simples, facilitant le développement, la conception et le dépannage des composants.<br>
• Il permet le développement de plusieurs fournisseurs grâce à la standardisation des composants réseau.<br>
• Il encourage la normalisation de l'industrie en définissant clairement les fonctions qui se produisent à chaque couche du modèle.<br>
• Il permet à différents types de matériels et de logiciels de communiquer.<br>
• Il empêche les changements dans une couche d'affecter d'autres couches pour accélérer le développement.<br><br>
</font>

<h4>Layers</h4>
7 . Application<br>
6 . Presentation<br>
5 . Session<br>
4 . Transport<br>
3 . Network<br>
2 . Data Link<br>
1 . Physical<br>


<h4>Layers Functions</h4>


<table border cols=1>
	<tr>
		<th valign="top" colspan="4">OSI Layers</th>
	</tr>
	<tr> <th valign="top">Level</th>  <th valign="top">Name</th>  <th valign="top">Functions</th> <th valign="top">Protocols</th> </tr>
	<tr> <td valign="top">7</td>  <td valign="top">Application</td>  <td valign="top">
		
■ Ensemble des applications installées sur un système<br><br>


	</td>  

<td valign="top">http, ftp, ...</td>
</tr>
	<tr> <td valign="top">6</td>  <td valign="top">Presentation</td>  <td valign="top">
	
■ formatage des données (images, vidéo, texte,…)<br>
■ cryptage<br><br>	

	</td>  
<td valign="top"></td>

</tr>
	<tr> <td valign="top">5</td>  <td valign="top">Session</td>  <td valign="top">
	
■ séparation des échanges entre applications <br>
exple: les données de Skype ne doivent pas etre envoyées à firefox<br><br>
	

	</td>  
<td valign="top"></td>

</tr>
	<tr> <td valign="top">4</td>  <td valign="top">Transport</td>  <td valign="top">
	
■ multiplexage: reconnaissance des données (web, mail, ftp, voip,…)<br><br>	

	</td>  
<td valign="top">TCP, UDP</td>

</tr>
	<tr> <td valign="top">3</td>  <td valign="top">Network</td>  <td valign="top">

■ Sélection du chemin<br><br>		

	</td>  

<td valign="top">IP</td>

</tr>
	<tr> <td valign="top">2</td>  <td valign="top">Data Link</td>  <td valign="top">
	
■ Préparation de l’information pour l’envoi sur le media<br><br>	


	</td>  
<td valign="top"></td>

</tr>
	<tr> <td valign="top">1</td>  <td valign="top">Physical</td>  <td valign="top">
		
■ Transmission physique de l’information<br>

	</td>  
<td valign="top"></td>
</tr>
</table>

<hr>

<img src="/data/NETWORK/FUND/OSI/OSI-layers.jpg">


<h4>OSI Vs TCP IP</h4>
<img src="/data/NETWORK/FUND/TCP-IP/OSI-&-TCP-IP.jpg"><br><br>
<img src="/data/NETWORK/FUND/TCP-IP/TCP-IP-Updated.png">