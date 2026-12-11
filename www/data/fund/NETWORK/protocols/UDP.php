<h3>User Datagram Protocol (UDP)</h3>

Sans connexion


<p>Il est non fiable et sans connexion. Son utilisation présuppose que l'on n'a pas besoin ni du contrôle de flux, ni de la conservation de l'ordre de remise des paquets. Par exemple, on l'utilise lorsque la couche application se charge de la remise en ordre des messages.</p>



<p>UDP est lui un protocole non orienté connexion, c'est-à-dire qu’il n’offre pas de fonction de contrôle du bon acheminement :</p>

<font color="green">
<ul>
<li>Aucune vérification logicielle de la livraison des messages
<li>Pas de réassemblage des messages entrants
<li>Pas d‘accusé de réception
<li>Aucun contrôle de flux
</ul></font>

<p>Cependant, UDP offre l’avantage de nécessiter moins de bande passante que TCP. Il peut donc être
intéressant d’utiliser ce protocole pour l’envoi de messages ne nécessitant pas de contrôle de qualité.</p>
