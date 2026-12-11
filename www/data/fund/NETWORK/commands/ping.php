<h3>Ping Command</h3>


<p>Ping est un outil bien connu pour vérifier la connectivité réseau entre deux hôtes IP. Il a été créé en 1983 par Mike Muus qui a écrit un article à propos de son outil.The Story of the PING Program" (L'histoire du programme Ping) peu de temps avant de mourir en 2000 dans un accident de voiture.</p>


<p>Ping est installé par défaut sur les systèmes d'exploitation Windows, Apple et Linux/Unix. Il utilise le protocole ICMP qui a été créé pour vérifier la connectivité et obtenir des informations à propos des machines dans un réseau IP. ICMP est encapsulé dans un paquet IP, mais est considéré comme faisant partie de la couche IP ou Internet</p>


<h4>Fonctionnement de Ping</h4>
<p>Ping envoie des très petits paquets vers un hôte IP qui va répondre en envoyant des paquets en retour. Les paquets ICMP envoyé à l'hôte sont appelés <font color="blue">echo_request</font> et les paquets envoyés en retour <font color="blue">echo_response</font>.</p>


<h4>Le TTL ou Time-To-Live (Temps-de-Vie)</h4>
<p>Le TTL ou Time-To-Live (Temps-de-Vie) nous donne une indication sur le nombre de routeurs entre la source et la destination. Le TTL est utilisé pour empêcher qu'un paquet IP ne tourne en boucle indéfiniment dans un réseau IP et ne mène à son effondrement. La valeur initiale du TTL d'un paquet IP est de 255 et est ensuite est décrémentée de 1 chaque fois que le paquet traverse un routeur. Quand la valeur la valeur de 1 est atteinte, le paquet est détruit par un routeur. La valeur TTL est contenue dans chaque paquet IP incluant les paquets ICMP. Le TTL donné par la commande Ping est en fait la valeur TTL d'un paquet de type echo_response. Par défaut, Windows va décroitre le TTL de 128 et Ubuntu Linux de 192. </p>

ping -t host : infinite response