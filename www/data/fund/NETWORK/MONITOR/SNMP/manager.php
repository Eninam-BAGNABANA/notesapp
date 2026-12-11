<h3>SNMP Manager</h3>

<p>L'administrateur, sur sa machine d'administration, dispose d'un outil dit "manager". C'est avant tout
un client, dans la mesure où c'est lui qui envoie les requêtes aux divers agents SNMP du réseau. Il
devra aussi disposer d'une fonction serveur, car il doit rester à l'écoute des alertes que les divers
équipements sont susceptibles d'émettre à tout moment.</p>

<p>Tous les équipements disposent d'un agent SNMP, la station d'administration dispose du "manager"</p>


<p>l'administrateur peut, en théorie, observer le comportement de la totalité de son
réseau depuis sa station d'administration. C'est vrai pour un LAN, c'est aussi vrai pour un WAN
(entendez par là que l'équipement à administrer peut se trouver à des centaines de kilomètres).</p>

<p>Les "boîtes noires" (routeurs, switches...) sont équipés éventuellement d'un agent SNMP (c'est une question de prix).</p>

<p>Pour les serveurs et les stations il existe probablement un logiciel à installer, quelque soit le système
(sérieux). Pour Linux, c'est "NET-SNMP" (ou "UCD-SNMP"),</p>

<p>Le Manager dispose d'un serveur qui reste à l'écoute, sur le port UDP 162, des éventuels signaux d'alarme.</p>

<p>Juste pour donner un exemple, voyons ce que ça donne, si, depuis une machine Linux, nous
interrogeons l'agent SNMP d'une station Windows XP.</p>

<p>Nous faisons ça avec un outil dont Linux a le secret, et que nous verrons plus loin. Sa particularité
est de produire une sortie strictement illisible pour le non initié. Il s'agit de snmpwalk.</p>

<p>Le but n'est pas ici de tout comprendre mais juste de donner une idée des informations que l'on peut
obtenir. La sortie faisant 1577 lignes, nous n'en verrons que quelques unes.</p>

<p>L'agent utilise le port 161 et le manager, le port 162.</p>