<h3>Multicast</h3>



<h4>Multicast</h4>

<p><font color="red">Multicast (FF00::/8)</font> Again, as in IPv4, packets addressed to a multicast address are
delivered to all interfaces tuned into the multicast address. Sometimes people call them
“one-to-many” addresses. It’s really easy to spot a multicast address in IPv6 because they
always start with FF. We’ll get deeper into multicast operation coming up in, “How IPv6 Works in an Internetwork.”</p>

<p>Le protocole IPv6 généralise l'utilisation des adresses multicast qui remplacent les adresses de type broadcast qui n'existent plus en IPv6 . la raison de cette disparition est que l'émission d'un paquet broadcast était très pénalisante pour toutes les machines se trouvant sur um meme lien.</p>

<p>Une adresse multicast est une adresse désignant un groupe d'interfaces donné. Une interface est libre de s'abonner à un groupe ou de le quitter à tout moment , c'est donc moins pénalisant qu'en IPv4.</p>

Le format des adresses multicast est le suivant:
<font color="green">
<ul>
<li>ff01: noeud local, les paquets ne quittent pas l'interface
<li>ff02: lien local, les paquets ne quittent pas le lien
<li>ff05: site local, les paquets ne quittent pas le site
</ul></font>
