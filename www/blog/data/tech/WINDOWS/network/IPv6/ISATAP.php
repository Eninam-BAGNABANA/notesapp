<h3>Intra Site Automatic Tunneling Address Protocol (ISATAP)</h3>


Permet la communication IPv6 sur un intranet IPv4.

<ul>
<li> Peut être activé en configurant un enregistrement d’hôtes ISATAP.
<li> Connecte tous les nœuds à un réseau IPv6 unique. 
<li> Utilise l’adresse IPv4 comme partie de l’adresse IPv6 :
<li>Adresse privée : FD00::0:5EFE:192.168.137.133
<li>Adresse publique : 2001:db8::200:5EFE:131.107.137.133
</ul>


Vous pouvez configurer ISATAP en :

<font color="green">
<ul>
<li>Configurant un enregistrement ISATAP hôte dans DNS
<li>Configurant un fichier hôtes
<li>Utilisant l’applet Windows PowerShell Set‑NetIsatapConfiguration ‑Router x.x.x.x
<li>Utilisant la commande Netsh Interface IPv6 ISATAP Set Router x.x.x.x
<li>Configurant les paramètres de la Stratégie de groupe ISATAP Nom du routeur
</ul></font>


