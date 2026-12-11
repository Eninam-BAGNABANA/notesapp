<h3>Rapid Spanning Tree Protocol (RSTP)</h3>


<p>En 1998, l'IEEE publie le document 802.1w qui accélère la convergence du protocole STP après un changement de topologie. Il est inclus dans standard IEEE 802.1D-2004. Tandis que le STP classique peut prendre de trente à cinquante secondes pour converger après un changement de topologie, RSTP est capable de converger en trois fois la valeur du délai Hello (deux secondes par défaut pour un Hello, c'est-à-dire 3 × 2 = 6 secondes de temps de convergence.)2,3.</p>

<h4>Rôle des ports RSTP</h4>
•	<font color="blue">Root</font> : le port le plus près (en termes de coût du chemin) du root bridge.<br>
•	<font color="blue">Designated</font> : le port qui transmet les trames sur un segment.<br>
•	<font color="blue">Alternate</font> : un port distinct du root port vers le root bridge. Il s'agit du meilleur chemin "alternatif" vers le root bridge, et passe (en cas de changement de défaillance du port root) directement à l'état forwarding.<br>
•	<font color="blue">Backup</font> : Lors d'une connexion redondante d'un segment vers un autre bridge (deux connexion vers le même domaine de collision) un autre port vers un segment connecté au pont. L'un des ports (selon la priorité) aura comme rôle celui de Backup.<br><br>

Le fonctionnement général de RSTP est semblable à celui du STP classique. Les différences sont les suivantes :<br>
•	une défaillance du root bridge est détectée en trois délais hello, c'est-à-dire six secondes avec les valeurs par défaut ;<br>
•	les ports qui ne sont pas connectés à d'autres commutateurs (edge ports) peuvent basculer immédiatement dans l'état forwarding. <br>
RSTP continue à observer l'arrivée de BPDU sur ces ports pour s'assurer qu'aucune boucle n'est possible. Si un BPDU est observé, le port bascule dans le statut non edge ;<br>


<p>•	contrairement au STP classique, RSTP réagit aux annonces BPDU qui proviennent du root bridge. Un bridge RSTP diffuse son information RSTP sur ses designated ports. Si un bridge reçoit un BPDU indiquant un meilleur root bridge, il place tous les autres ports dans l'état discarding et informe ce bridge qu'il est le meilleur chemin vers le root. En recevant cette information, celui-ci peut faire transiter le port vers ce bridge immédiatement dans l'état forwarding sans passer par les états listening et learning, puisque aucune boucle n'est possible. Ceci constitue une amélioration majeure en termes de vitesse de convergence ;</p>

<p>•	RSTP conserve des informations au sujet d'un chemin alternatif vers le root bridge, ainsi qu'un chemin de backup vers les segments, ceci permet une transition rapide en cas de problème sur une liaison.</p>

<img src="/DATA/NETWORK/cisco/switching/rstp-states.jpg"><br><br>