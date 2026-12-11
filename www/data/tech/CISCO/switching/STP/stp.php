<h3>Spanning Tree Protocol</h3>

<h4>History</h4>
<p>Long ago, a company called Digital Equipment Corporation (DEC) created the original version of Spanning Tree Protocol (STP). 
The IEEE later created its own version of STP called 802.1d.</p>

<p>Routing protocols like RIP, EIGRP, and OSPF have processes for preventing loops from
occurring at the Network layer, but if you have redundant physical links between your
switches, these protocols won’t do a thing to stop loops from occurring at the Data Link layer.
That’s exactly why STP was developed—to put an end to loop issues in a layer 2 switchednetwork.</p>



<h4>Introduction</h4>
<p>Le Spanning Tree Protocol (algorithme de l'arbre recouvrant, aussi appelé STP) est un protocole réseau de niveau 2 permettant de déterminer une topologie réseau sans boucle (appelée arbre) dans les LAN avec ponts. Il est défini dans la norme IEEE 802.1D et est basé sur un algorithme décrit par Radia Perlman en 1985</p>

<p>Spanning Tree Protocol (STP) achieves its primary objective of preventing network loops on
layer 2 network bridges or switches by monitoring the network to track all links and shut
down the redundant ones. STP uses the spanning-tree algorithm (STA) to first create a
topology database and then search out and disable redundant links. With STP running,
frames will be forwarded on only premium, STP-chosen links.</p>


<h4>Le problème </h4>
<img src="/DATA/NETWORK/cisco/switching/STP/loop.jpg"><br>
<p>This is a switched network with a redundant topology that includes switching loops. Without
some type of layer 2 mechanism in place to prevent a network loop, this network is
vulnerable to nasty issues like </p>

<font color="green"><ul>
<li>broadcast storms, 
<li>multiple frame copies, 
<li>and MAC table thrashing!
</ul></font>


<p>Les réseaux commutés de type Ethernet doivent avoir un chemin unique entre deux points, cela s'appelle une topologie sans boucle. En effet, la présence de boucle génère des tempêtes de diffusion qui paralysent le réseau : tous les liens sont saturés de trames de diffusion qui tournent en rond dans les boucles et les tables d'apprentissage des commutateurs deviennent instables.</p>

<p>Une solution serait de ne pas tirer les câbles en surnombre de manière à ne pas avoir de boucles dans le réseau. Néanmoins, un bon réseau doit aussi offrir de la redondance pour proposer un chemin alternatif en cas de panne d'une liaison ou d'un commutateur.</p>


<p>L'algorithme de « spanning tree minimum » garantit l'unicité du chemin entre deux points du réseau tout en n'interdisant pas les câbles en surnombre. Pour cela, il bloque administrativement certains ports des commutateurs.</p>


<h4>Mode de fonctionnement </h4>

L'algorithme STP procède en plusieurs phases :
<font color="green">
<ol>
<li>élection du commutateur racine, 
<li>détermination du port racine sur chaque commutateur, 
<li>détermination du port désigné sur chaque segment, 
<li>blocage des autres ports.
</ol></font>

<font color="blue">Élection du commutateur racine</font>
<p>Une topologie sans boucle ressemble à un arbre et à la base de chaque arbre, on trouve ses racines (roots). Dans un réseau commuté, le root bridge (commutateur racine) est élu. Chaque commutateur a une adresse MAC et un numéro de priorité paramétrable (0x8000 par défaut), ces deux nombres constituant l'identifiant de pont (bridge identifier, BID). Le commutateur avec la priorité la plus basse l'emporte, et en cas d'égalité, c'est l'adresse MAC la plus basse qui l'emporte.</p>
<p>En général, l'administrateur du réseau influence le résultat de l'élection pour que le commutateur racine choisi soit le plus près possible du cœur de réseau. Pour cela, il configure la priorité du commutateur racine le plus opportun en fonction de la topologie du réseau, ainsi que la priorité d'un autre commutateur qui deviendra commutateur racine en cas de défaillance du commutateur racine principal.</p>

<font color="blue">Détermination des ports racine</font>
<p>Les autres commutateurs du réseau vont alors déterminer quel est le port qui possède la « distance » la plus courte vers le commutateur racine. Pour cela, ils utilisent le « coût » de chaque lien traversé, ce coût dépendant de la bande passante du lien. Le « port racine » (root port, RP) sera celui qui mène le plus directement au commutateur racine. Chaque commutateur doit avoir un seul root port. L'élection d'un root port est effectuée d'après les champs path cost et port ID d'un paquet BPDU. En cas d'égalité, c'est le port ayant le port ID le plus faible qui sera élu.</p>

<font color="blue">Détermination des ports désignés</font>
<p>Pour chaque segment réseau reliant des commutateurs, un « port désigné » (designated port, DP) est ensuite déterminé. Ces segments peuvent relier plus de deux commutateurs. Le port désigné est le port relié au segment qui mène le plus directement à la racine.</p>

<font color="blue">Blocage des autres ports </font><br>
<p>Les ports qui ne sont ni racine, ni désignés sont bloqués. Un port bloqué peut recevoir des paquets BPDU mais ne peut pas en émettre.</p>


<h4>Changements de topologie</h4>
En cas de changement de topologie, lorsqu'un lien est coupé ou qu'un commutateur tombe en panne ou est éteint, l'algorithme est exécuté à nouveau et un nouvel arbre recouvrant est mis en place. Les boucles assurent donc de la redondance.<br><br>


<h4>Technic</h4>

The Spanning Tree Election process goes through some clearly defined steps which ultimately defines the "Designated Port" for each segment<br><br>

<font color="blue">Step 1 - The bridge with the lowest "Bridge ID" (BID) becomes the "Root Bridge"</font><br>
                                        BID = priority (default 32768) + Mac Address (lowest MAC wins - like golf, lowest score wins!)<br><br>

 <font color="blue">Step 2 - Root Port selection - Which port on the non-root bridges has the lowest path cost to the root bridge?</font><br>
                                            If all path costs are equal, which connected bridge has the lowest BID?<br>
                                            which advertised switchport is the lowest numbered port?<br><br>

<font color="blue">Step 3 - Designate Port selection - (1 per segment) Lowest path cost to root bridge</font><br>
                                             If all costs are equal, which non-root bridge has the lowest BID?<br><br>

 <font color="blue">Step 4 - Block all other ports</font><br><br>

 
 <h4>Port Costs</h4>
Cost = connection speed in Mbps or Gbps<br>
10 Mbps = cost of 100<br>
100 Mbps = cost of 19<br>
1Gbps = cost of 4<br>
10Gbps = cost of 2<br><br>
 

***RSTP introduces the "Alternate Port" and the "Backup Port" but for basic STP designated port election, this is the process.<br><br>



