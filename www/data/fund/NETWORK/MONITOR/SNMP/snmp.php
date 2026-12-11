<h3>Simple Network Management Protocol</h3>

<p>Simple Network Management Protocol (abrégé SNMP), en français <font color="blue">« protocole simple de gestion de réseau »</font>, est un protocole de communication qui permet aux administrateurs réseau de gérer les équipements du réseau, de superviser et de diagnostiquer des problèmes réseaux et matériels à distance.</p>

<h4>Principe</h4>
Les systèmes de gestion de réseau sont basés sur trois éléments principaux : <br>
<font color="green">
<ul>
<li>un superviseur (manager), <br>
<li>des nœuds (nodes) <br>
<li>et des agents.
</ul>
</font>

 
Dans la terminologie SNMP, le synonyme manager est plus souvent employé que superviseur. <br>

<p><font color="red">Le superviseur</font> est la console qui permet à l'administrateur réseau d'exécuter des requêtes de gestion (management).</p> 

<p><font color="red">Les agents</font> sont des entités qui se trouvent au niveau de chaque interface, connectant au réseau l'équipement géré (nœud) et permettant de récupérer des informations sur différents objets.</p><br><br>

<p><font color="blue">Commutateurs, concentrateurs, routeurs, postes de travail et serveurs (physiques ou virtuels)</font> sont des exemples d'équipements contenant des objets gérables. Ces objets gérables peuvent être des informations matérielles, des paramètres de configuration, des statistiques de performance et autres objets qui sont directement liés au comportement en cours de l'équipement en question. Ces objets sont classés dans une sorte de base de données arborescente définie par l'ISO1 appelée <font color="blue">MIB (« Management Information Base »)</font>. SNMP permet le dialogue entre le superviseur et les agents afin de recueillir les objets souhaités dans la MIB.</p>

L'architecture de gestion du réseau proposée par le protocole SNMP est donc fondée sur trois principaux éléments :<br><br>

•	les équipements gérés (managed devices) sont des éléments du réseau (ponts, commutateurs, concentrateurs, routeurs ou serveurs), contenant des « objets de gestion » (managed objects) pouvant être des informations sur le matériel, des éléments de configuration ou des informations statistiques ;<br><br>

•	les agents, c'est-à-dire les applications de gestion de réseau résidant dans un périphérique, sont chargés de transmettre les données locales de gestion du périphérique au format SNMP ;<br><br>

•	les systèmes de gestion de réseau (network management systems notés NMS), c'est-à-dire les consoles à travers lesquelles les administrateurs peuvent réaliser des tâches d'administration.<br><br>


<b>En pratique</b><br>
Concrètement, dans le cadre d'un réseau, SNMP est utilisé :<br>
•	pour administrer les équipements ;<br>
•	pour surveiller le comportement des équipements.<br><br>

<p>Une requête SNMP est un datagramme UDP habituellement envoyée par le manager à destination du port 161 de l'agent. Les schémas de sécurité dépendent des versions de SNMP (v1, v2 ou v3). Dans les versions 1 et 2, une requête SNMP contient un nom appelé communauté, utilisé comme un mot de passe. Sur de nombreux équipements, la valeur par défaut de communauté est public ou private. Pour des raisons de sécurité, il convient de modifier cette valeur. Un nom de communauté différent peut être envisagé pour les droits en lecture et ceux en écriture. Les versions 1 et 2 du protocole SNMP comportent de nombreuses lacunes de sécurité. C'est pourquoi les bonnes pratiques recommandent de n'utiliser que la version 3. Pour les tâches d'administration de serveurs sensibles via SNMP (reboot, etc.), la version 3 montre tout de même certaines limites en sécurité (chiffrement plutôt faible).</p>

<p>Un grand nombre de logiciels libres et propriétaires utilisent SNMP pour interroger régulièrement les équipements et produire des graphes rendant compte de l'évolution des réseaux ou des systèmes informatiques (<font color="blue">Centreon, NetCrunch 5, MRTG, Cacti, Shinken, Nagios, Zabbix</font>).
Le protocole SNMP définit aussi un concept d'interruptions2 (traps en anglais). Une fois défini, si un certain événement se produit, comme le dépassement d'un seuil, l'agent envoie un paquet UDP sur le port 162 du serveur de supervision.</p>

<b>Autres utilisations</b><br><br>
Le protocole SNMP peut aussi être utilisé dans le domaine industriel. SNMP sert à transporter des informations ne concernant pas le réseau informatique et transporte alors des informations applicatives industrielles.
Le SNMP permet également de rétablir l'accès à un pare-feu.<br><br>



SNMPv1 Supports plaintext authentication with community strings and uses only UDP.<br><br>

<p>SNMPv2c Supports plaintext authentication with community strings with no encryption but provides GET BULK, which is a way to gather many types of information at once and minimize the number of GET requests. It offers a more detailed error message reporting method called INFORM, but it’s not more secure than v1. It uses UDP even though it can be configured to use TCP.</p>

<p>SNMPv3 Supports strong authentication with MD5 or SHA, providing confidentiality (encryption) and data integrity of messages via DES or DES-256 encryption between agents and managers. GET BULK is a supported feature of SNMPv3, and this version also uses TCP.</p>