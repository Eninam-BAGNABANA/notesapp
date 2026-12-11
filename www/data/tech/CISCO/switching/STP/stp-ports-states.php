<h3>STP Ports States</h3>
<p>Cinq états de ports peuvent rencontrés consécutivement sur un port avant que STP ait convergé. Chaque état comporte un délai qui varie en fonction de la version de STP utilisée sur le commuateur Cisco. En voici les propriétés.
Le compteur "age maximum" (Max Age) de 20 secondes par défaut est le temps maximal avec que STP effectue de nouveaux calculs quand une interface ne reçoit plus de BPDUs. Le temps de "forwarding" de 15 secondes par défaut est le temps de passage d'un état "listening" à "learning" et de "learning" à "forwarding". Bref, une topologie peut prendre jusqu'à 50 secondes avant de converger et de transférer du trafic. Aussi, la fréquence d'envoi de BPDUs Hello est de 2 secondes par défaut.</p>



<br><br>
<font color="blue">Etat « Blocking »</font>
<ul>
  <li>Rejette toutes les trames de données venant du segment attaché 
  <li>Rejette toutes les trames de données venant d'un autre port de transfert 
  <li>N'intègre aucune emplacement de station dans sa MAC table (il n'y pas d'apprentissage) 
  <li>Reçoit les BPDUs et les transmet à son système 
  <li>N'envoie pas de BPDUs reçus de son système 
  <li>Répond à SNMP
</ul>
	<br><br>

<font color="blue">Etat « Listening »</font>
  <li>Rejette toutes les trames de données venant du segment attaché 
  <li>Rejette toutes les trames de données venant d'un autre port de transfert 
  <li>N'intègre aucune emplacement de station dans sa MAC table (il n'y pas d'apprentissage) 
  <li>Reçoit les BPDUs et les transmet à son système 
  <li>Envoie les BPDUs reçus de son système 
  <li>Répond à SNMP<br><br>

<font color="blue">Etat « Learning »</font>
  <li>Rejette toutes les trames de données venant du segment attaché 
  <li>Rejette toutes les trames de données venant d'un autre port de transfert 
  <li>Intègre les emplacements de station dans sa MAC table (apprentissage) 
  <li>Reçoit les BPDUs et les transmet à son système 
  <li>Envoie les BPDUs reçus de son système 
  <li>Répond à SNMP<br><br>

<font color="blue">Etat « Forwarding »</font>
  <li>Commute toutes les trames de données venant du segment attaché 
  <li>Commute toutes les trames de données venant d'un autre port de transfert 
  <li>Intègre les emplacements de station dans sa MAC table (apprentissage) 
  <li>Reçoit les BPDUs et les transmet à son système 
  <li>Envoie les BPDUs reçus de son système 
  <li>Répond à SNMP<br><br>

<font color="blue">Etat « Disabled »</font>
  Cet état est similaire à l'état « blocking » sauf que le port est considéré physiquement non opérationnel (shut down ou problème physique).<br><br>




<h4>Mode des ports sur les commutateurs en STP</h4>
Les ports des commutateurs où STP est actif sont dans l'un des états suivants :<br><br>
• <font color="blue">listening</font> : le commutateur « écoute » les BPDU et détermine la topologie réseau ;<br><br>
• <font color="blue">learning</font> : le commutateur construit une table faisant correspondre les adresses MAC aux numéros des ports ;<br><br>
• <font color="blue">forwarding</font> : un port reçoit et envoie des données, opération normale ;<br><br>
• <font color="blue">blocking</font> : un port provoquant une boucle, aucune donnée n'est envoyée ou reçue mais le port peut passer en mode forwarding si un autre lien tombe ;<br><br>
• <font color="blue">disabled</font> : désactivé, un administrateur peut manuellement désactiver un port s'il le souhaite.<br><br>

<h4>Steps</h4>
Au demarrage le device passe de :
<font color="green">
<ol>
<li>Listening<br>
<li>learning
<li>forwarding ou blocking (apres la convergence)
</ol></font>



Le délai de transition entre les modes listening vers learning et learning vers forwarding est nommé <font color="red">forward delay</font>, il est fixé par le root bridge et vaut quinze secondes par défaut.<br>
Quand un client tel qu'un ordinateur, une imprimante ou un serveur est connecté au réseau, son port se mettra automatiquement d'abord en mode listening puis en mode learning, avant de se mettre en mode forwarding.

<p>Pour raccourcir le délai de latence allant de trente à cinquante secondes inhérent à la connexion d'un nouveau périphérique, le Rapid STP a été développé et standardisé par la norme IEEE 802.1w ; il permet à un port de commutateur de passer directement en mode forwarding.
Il est également possible d'exclure certains ports du fonctionnement du spanning tree, pour autant que l'on soit sûr qu'aucune boucle n'est possible sur ceux-ci.</p>
<br><br>
