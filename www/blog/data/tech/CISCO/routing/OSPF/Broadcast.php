<h3>OSPF in Broadcast Networks</h3>

<p>Dans les réseaux à accès multiple, OSPF choisit un DR et un BDR. Le DR est responsable de la collecte et de la distribution des LSVs envoyées et reçues. Le DR utilise l'adresse IPv4 multicast 224.0.0.5 qui est destinée à tous les routeurs OSPF.</p>

<p>Un BDR est également sélectionné en cas de panne du routeur DR. Le BDR écoute passivement et maintient une relation avec tous les routeurs. Lorsque le DR arrête de produire des paquets Hello, le BDR s'autodésigne comme DR et en assume le rôle.</p>

<p>Tous les autres routeurs deviennent un DROTHER (un routeur qui n'est ni le DR ni le BDR). Les DROTHER utilisent l'adresse à accès multiple 224.0.0.6 (tous les routeurs désignés) pour envoyer les paquets OSPF au DR et au BDR. Seuls le DR et le BDR écoutent le 224.0.0.6.</p>


<h4>Processus d'élection DR/BDR par défaut</h4>

<ul>
<li>La sélection du DR et du BDR OSPF est basée sur les critères suivants, dans l'ordre indiqué:
<li>Les routeurs du réseau choisissent le routeur ayant la priorité d'interface la plus élevée comme étant le DR. Le routeur ayant la deuxième priorité d'interface la plus élevée est choisi comme BDR. 
<li>La priorité peut être tout nombre compris entre 0 et 255. 
<li>Si la valeur de priorité de l'interface est définie sur 0, cette interface ne peut pas être sélectionnée comme DR ou BDR. 

<li>La priorité par défaut des interfaces de diffusion à accès multiple est de1.
<li>Si les priorités d'interface sont égales, c'est le routeur dont l'ID est le plus élevé qui est choisi comme DR. Le routeur ayant le deuxième ID le plus élevé est choisi comme BDR.


<li>Le processus de sélection a lieu dès que le premier routeur avec une interface OSPF devient actif sur le réseau actif. Si certains routeurs du réseau n'ont pas fini de démarrer, il est possible qu'un routeur avec un ID de routeur plus bas devienne le DR.
<li>L'ajout d'un nouveau routeur ne déclenche pas un nouveau choix.
</ul>


Une fois le DR choisi, ce routeur reste le DR jusqu'à ce l'un des événements ci-dessous survienne.
<ul>
<li>le DR défaille
<li>Le processus OSPF exécuté sur le DR échoue ou s'arrête.
<li>L'interface à accès multiple sur le DR échoue ou est désactivée.
</ul>
En cas de panne du DR, le BDR devient automatiquement le DR, même si un DROTHER de priorité ou d'ID de routeur plus élevés a été ajouté au réseau après la sélection initiale du DR et du BDR. Cependant, une fois qu'un BDR est promu en DR, une nouvelle élection de BDR a lieu et le DROTHER ayant la plus haute priorité ou l'ID de routeur est élu comme nouveau BDR.

<h4>default-information originate</h4>

<p>La commande de configuration de routeur default-information originate . R2 devient donc la source des informations de la route par défaut et la route statique par défaut est propagée dans les mises à jour OSPF.(Broadcast Networks)</p>

<font color="blue">
R2(config)# router ospf 10<br> 
R2(config-router)# default-information originate <br>
R2(config-router)# end <br>
</font>

<p>Vous pouvez vérifier les paramètres de route par défaut sur R2 en utilisant la commande show ip route . Vous pouvez également vérifier que R1 et R3 ont reçu une route par défaut.</p>

<p>Notez que l'origine de la route sur R1 est O*E2, ce qui signifie qu'elle a été apprise en utilisant OSPFv2. L'astérisque identifie cette route comme une bonne candidate pour la route par défaut. </p>

<p>La désignation E2 indique qu'il s'agit d'une route externe. La signification de E1 et E2 dépasse le champ d'application de ce module.</p>
