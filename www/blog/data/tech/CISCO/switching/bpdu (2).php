
<h3>Bridge Protocol Data Units (BPDU) </h3>
<p>Les BID et autres informations du protocole spanning tree sont transportés dans des unités de trames de données spéciales nommées BPDU (Bridge Protocol Data Units). Les BPDU sont échangées régulièrement (toutes les deux secondes) et permettent aux commutateurs de garder une trace des changements sur le réseau afin d'activer ou de désactiver les ports requis. Quand un commutateur ou un pont est raccordé au réseau, il commence par envoyer des BPDU afin de déterminer la topologie du réseau, avant de pouvoir commencer à transférer des données.</p><br>

Il existe trois types de BPDU :<br><br>
<font color="green">
•	la configuration BPDU(CBPDU), utilisé pour le calcul du spanning tree ;<br><br>
•	la notification de changement de topologie Spanning Tree Topology Change Notification (TCN BPDU), utilisé pour annoncer les changements topologiques ;<br><br>
•	l'acquittement de changement de notification de la Topologie Topology Change Acknowledgment (TCA BPDU).<br><br>
</font>


Les BPDU sont envoyés sur l'adresse multicast 01:80:C2:00:00:00.<br><br>


