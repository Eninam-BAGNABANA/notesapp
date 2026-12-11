<h3>OSPF Router ID</h3>

<p>Un ID de routeur OSPF est une valeur 32 bits, représentée par une adresse IPv4. Il est utilisé pour identifier de manière unique un routeur OSPF, et tous les paquets OSPF incluent l'ID du routeur d'origine. </p>

<p>Chaque routeur doit disposer d'un ID de routeur pour pouvoir participer à un domaine OSPF. Il peut être défini par un administrateur ou attribué automatiquement par le routeur. L'ID du routeur est utilisé par un routeur compatible OSPF pour faire ce qui suit :</p>

<p>- <font color="blue">Participer à la synchronisation des bases de données OSPF</font>: Pendant l'état Exchange, le routeur ayant l'ID de routeur le plus élevé enverra d'abord leurs paquets de descripteur de base de données (DBD). </p>

<p>- <font color="blue">Participer à l'élection du routeur désigné (DR)</font> : Dans un environnement LAN multiaccès, le routeur avec l'ID de routeur le plus élevé est élu le DR. Le périphérique de routage dont l'ID est le deuxième plus élevé devient le routeur désigné de secours (BDR).</p>


<h4>Configuration</h4>

R5(config)#router ospf 1<br>
R5(config-router)#router-id 5.5.5.5<br>
R5(config-router)#end<br>
R5#clear ip ospf process<br><br>

<h4>Priority in ID Value Choosing</h4>

<ol>
<li>■ ID= Router ID Value (If Value set)<br>
<li>■ ID= highest IP of loopback Interfaces (If Router ID value not set)<br>
<li>■ ID= Highest IP of Physical interfaces (If Loopback interfaces not set)<br>
</ol>

<font color="red">Configurer une interface de bouclage comme ID de routeur</font><br><br>

<p>Au lieu de s'appuyer sur l'interface physique, l'ID du routeur peut être affecté à une interface de bouclage. En règle générale, l'adresse IPv4 pour ce type d'interface de bouclage doit être configurée en utilisant <font color="blue">un masque de sous-réseau de 32 bits (255.255.255.255)</font>. Cette méthode permet de créer une route d'hôte de façon efficace. Une route hôte 32 bits ne serait pas annoncée comme une route vers d'autres routeurs OSPF.</p>

<p>OSPF n'a pas besoin d'être activé sur une interface pour que cette interface soit choisie comme ID de routeur.</p>

<img src="/DATA/NETWORK/CISCO/Routing/OSPF/ID-01.png">
