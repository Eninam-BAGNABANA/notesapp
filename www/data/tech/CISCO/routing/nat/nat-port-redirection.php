<h3>Port Redirection</h3>

<p>Dans un souci d’économie d’adresse IP, chaque réseau d’entreprise et chaque réseau domestique sont avec des adresses IP dites « privées » en 192.168.0.0, 172.16.0.0, 10.0.0.0 par exemple. Pour pouvoir faire communiquer les réseaux en adresses IP privée sur le WAN, il est indispensable de configurer le NAT overload. Mais de cette façon, il est impossible de faire communiquer un réseau privé avec un autre réseau privé via le WAN.</p>


Objectif :
Dans notre cas, nous voulons juste rendre accessible notre serveur WEB cisco.fr via l’IP publique 132.78.241.30 de l’entreprise JAUNE.


<h4>Syntax</h4>
<font color="blue">
Router(config)#ip nat inside source static <i>Transpot-Protocol</i> <i>Inside-local-IP</i> <i>Inside-local-Port</i> <i>Inside-Global-IP</i> <i>Inside-Global-Port</i></font><br><br>



Example :<br>

<font color="blue">Router(config)#ip nat inside source static tcp 192.168.1.2 80 132.78.241.30 80</font><br>
