<h3>SNMP Agents</h3>


<p>Chaque équipement que l'on voudra "manager" à distance devra disposer d'un agent SNMP. Cet
agent est un serveur, c'est à dire qu'il reste à l'écoute d'un port particulier : le port UDP 161.</p>


<p>La principale fonction de cet agent est de rester à l'écoute des éventuelles requêtes que
l'administrateur lui enverra. Lorsqu'il recevra une requête, il y répondra, s'il y est autorisé.</p>


<p>Plus exactement, il répondra si la requête est émise par une entité autorisée. Autrement dit, cet agent est
là pour écouter des requêtes et y répondre.</p>


<p>L'agent devra éventuellement pouvoir agir sur l'environnement local, si l'administrateur souhaite
modifier un paramètre.</p>

<p>Par ailleurs, l'agent SNMP pourra éventuellement émettre des alertes de sa propre initiative, si il a
été configuré pour ça. Par exemple, il pourra émettre une alerte si le débit sur une interface réseau
atteint une valeur considérée par l'administrateur comme critique. Il peut y avoir une multitude
d'alertes possibles, suivant la complexité de l'agent. La température du processeur, le taux
d'occupation des disques durs, le taux d'occupation CPU...</p>

<p>On pourra trouver des agents SNMP sur des hôtes (ordinateurs) mais aussi sur des routeurs, des
ponts, des switches...</p>
