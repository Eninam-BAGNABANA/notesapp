<h3>OSPF Packets</h3>

Les routeurs qui exécutent OSPF échangent des messages pour transmettre les informations de routage via cinq types de paquets.

<font color="green">
<ol>
<li>Paquet Hello
<li>Paquet DBD de description de base de données
<li>Paquet LSR de demande d'état de liens
<li>Paquet LSU de mise à jour d'état de liens
<li>Paquet LSA d'accusé de réception d'état de liens
</ol></font>

<h4>Paquet Hello</h4>


<p>Les paquets OSPFv2 Hello sont transmis à l'adresse de multidiffusion 224.0.0.5 (tous les routeurs OSPF) <font color="blue">toutes les 10 secondes</font>. Il s'agit de la valeur du minuteur par défaut sur les réseaux à accès multiple et point à point.</p>

<p>Remarque: Les paquets Hello ne sont pas envoyés sur les interfaces définies sur passive par la commande passive-interface .</p>

<p><font color="red">L'intervalle Dead</font> est la période pendant laquelle le routeur attend de recevoir un paquet Hello avant de déclarer le voisin en panne. Si l'intervalle Dead expire avant que les routeurs ne reçoivent un paquet Hello, le protocole OSPF supprime le voisin de sa LSDB. Le routeur diffuse vers la LSDB les informations concernant le voisin hors service vers toutes les interfaces compatibles OSPF. Cisco utilise par défaut le quadruple de l'intervalle Hello. Ce délai est de <font color="blue">40 secondes</font> sur les réseaux multi-accès et point à point.</p>


<p>Il peut être souhaitable de modifier les minuteurs OSPF afin que les routeurs détectent plus rapidement les défaillances du réseau. Cela augmente le trafic, mais le besoin d'une convergence rapide est parfois plus important que les inconvénients du trafic supplémentaire produit.</p>

<p>Remarque: Les valeurs par défaut des intervalles des paquets Hello et Dead sont basées sur les meilleures pratiques et doivent être modifiées uniquement dans de rares circonstances.</p>

<p>Les intervalles Hello et Dead OSPFv2 peuvent être modifiés manuellement au moyen des commandes suivantes de mode de configuration d'interface :</p>

<font color="blue">
Router(config-if)# ip ospf hello-interval <i>seconds</i><br>
Router(config-if)# ip ospf dead-interval <i>seconds</i><br><br>

Router(config-if)# no ip ospf hello-interval<br> 
Router(config-if)# no ip ospf dead-interval</font> pour rétablir les valeurs par défaut des intervalles<br>

<p>En exemple, l'intervalle Hello pour la liaison entre R1 et R2 est modifié à 5 secondes. Le Cisco IOS modifie automatiquement l'intervalle Dead pour le porter à 4 fois la valeur de l'intervalle Hello. Cependant, vous pouvez documenter le nouvel intervalle Dead dans la configuration en le réglant manuellement à 20 secondes, comme indiqué.</p>

<p>Lorsque le Minuteur Dead sur R1 expire, R1 et R2 perdent la contiguïté. R1 et R2 doivent être configurés avec le même intervalle Hello. Utilisez la commande show ip ospf neighbor sur R1 pour vérifier les contiguïtés de voisin.</p>

