<h3>SNMP Concept</h3>

<h4>Simple Network Management Protocol</h4>
<p>Simple Network Management Protocol (abrégé SNMP), en français « protocole simple de gestion de réseau », est un protocole de communication qui permet aux administrateurs réseau de gérer les équipements du réseau, de superviser et de diagnostiquer des problèmes réseaux et matériels à distance.</p>


<h4>Principe</h4>
<p>Les systèmes de gestion de réseau sont basés sur trois éléments principaux : </p>

<font color="green">
<ul>
<li>Un Superviseur (Manager)
<li>Des nœuds (Nodes)
<li>Des Agents
</ul></font>


<p>Dans la terminologie SNMP, le synonyme manager est plus souvent employé que superviseur.</p>

<p>Le superviseur est la console qui permet à l'administrateur réseau d'exécuter des requêtes de gestion (management).</p>

<p>Les agents sont des entités qui se trouvent au niveau de chaque interface, connectant au réseau l'équipement géré (nœud) et permettant de récupérer des informations sur différents objets.</p>

<p>Commutateurs, concentrateurs, routeurs, postes de travail et serveurs (physiques ou virtuels) sont des exemples d'équipements contenant des objets gérables. Ces objets gérables peuvent être des informations matérielles, des paramètres de configuration, des statistiques de performance et autres objets qui sont directement liés au comportement en cours de l'équipement en question. Ces objets sont classés dans une sorte de base de données arborescente définie par l'ISO1 appelée <font color="red">MIB (« Management Information Base »)</font>. SNMP permet le dialogue entre le superviseur et les agents afin de recueillir les objets souhaités dans la MIB.</p>


En pratique Concrètement, dans le cadre d'un réseau, SNMP est utilisé :

<font color="green">
<ul>
<li>pour administrer les équipements
<li>pour surveiller le comportement des équipements
</ul></font>

<p>
■ Une requête SNMP est un datagramme UDP habituellement envoyée par le manager à destination du port 161 de l'agent.<br> 
■ Les schémas de sécurité dépendent des versions de SNMP (v1, v2 ou v3).<br> 
■ Dans les versions 1 et 2, une requête SNMP contient un nom appelé communauté, utilisé comme un mot de passe.<br> 
■ Sur de nombreux équipements, la valeur par défaut de communauté est public ou private. <br>
■ Pour des raisons de sécurité, il convient de modifier cette valeur. <br>
■ Un nom de communauté différent peut être envisagé pour les droits en lecture et ceux en écriture. <br>
■ Les versions 1 et 2 du protocole SNMP comportent de nombreuses lacunes de sécurité.<br> 
■ C'est pourquoi les bonnes pratiques recommandent de n'utiliser que la version 3. <br>
■ Pour les tâches d'administration de serveurs sensibles via SNMP (reboot, etc.), la version 3 montre tout de même certaines limites en sécurité (chiffrement plutôt faible).</p>



<p>Le protocole SNMP définit aussi un concept d'interruptions (traps en anglais). Une fois défini, si un certain événement se produit, comme le dépassement d'un seuil, l'agent envoie un paquet UDP sur le port 162 du serveur de supervision.</p>


Autres utilisations
<p>Le protocole SNMP peut aussi être utilisé dans le domaine industriel. SNMP sert à transporter des informations ne concernant pas le réseau informatique et transporte alors des informations applicatives industrielles. Le SNMP permet également de rétablir l'accès à un pare-feu.</p>






