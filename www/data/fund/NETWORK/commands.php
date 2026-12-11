<h3>Network Usual Commands</h3>

<font color="blue">ping <i>ip or Hostname</i></font>: cette commande lance un programme qui utilise le protocol ICMP, utilisée sans options elle permet de savoir si une machine distante est accessible<br> <br>

<font color="blue">ping -v <i>ip or Hostname</i></font>: (réservée aux administrateurs) la commande affiche les packets ICMP qu’elle voit passer sur le réseau.<br><br>

<font color="blue">arp</font> : cette commande délivre les correspondances entre réseaux internets, utilisée sans options elle donne l’état courant des tables de la machine donnée.<br><br>

<font color="blue">netstat</font> : show actice connections with theirs ports .donne de nombreuses informations sur les interfaces, les sockets et les tables de routage.<br><br>

<font color="blue">netstat –r</font> : routage table of machine<br><br>

<font color="blue">nslookup</font> : lance des requêtes aux «Internet domain name server» pour avoir la liste des machines (hosts) connues sur le réseau. 
(Un programme similaire est disponible sur le réseau : dig.) permet d’obtenir l’adresse IP d’une machine à partir de son nom <br>
ex  nslookup servername<br><br>

<font color="blue">tracert</font> : affiche les différents réseaux traversés par les paquets entre deux machines distantes.<br><br>


<b>On Windows Systems</b><br>
<font color="blue">C:\Users\home>ipconfig</font>  Display Network Configuration<br><br>
<font color="blue">C:\Users\home>ipconfig  /all</font>  Display Network detailed Configuration<br><br>
<font color="blue">C:\Users\home>route print</font> Display routing tables (IPv4 and IPv6)<br><br>

