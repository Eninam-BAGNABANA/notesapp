<h3> Routing Mechanism</h3>


<p>Il convient de définir commutation de trames et commutation de paquets (routage). Car, si au premier abord il pourrait sembler que ces 2 termes désignent la 
 même chose, ce n’est pas du tout le cas. La première distinction vient du fait que la commutation de trames s’effectue au niveau de la couche 2 du modèle OSI,alors que le routage s’effectue au niveau de la couche 3 du modèle OSI. Cela indique donc que les routeurs et les commutateurs ne prennent pas leur décision avec les mêmes informations.</p>


<p>Pour joindre les hôtes non locaux, une machine va faire une requête ARP pour avoir l’adresse MAC de la station de destination, si la destination n’est pas 
locale la requête ARP va échouer, la station enverra alors la trame à sa passerelle par défaut, c'est-à-dire au routeur.
Le routeur examine l'adresse de destination de la couche 3 du paquet, effectue un ET logique binaire avec le masque de sous réseau pour identifier le réseau 
de destination et prendre la bonne décision de commutation.</p>

 
 
<h4>Informations importantes de la trame</h4>
•	Adresse IP source   <BR>
•	Adresse IP destination   <BR>
•	Adresse MAC source   <BR>
•	Adresse MAC destination   <BR> <BR>


<B> Couche 3 </B>   réseau   <BR>
•	Ajout de l’ Adresse IP source et de l’Adresse IP destination   <BR>
•	Couche 2    liaison de données   <BR>
•	Ajout de l’ Adresse MAC source et de l’Adresse MAC destination grâce a une requête ARP   <BR> <BR>


<B> Couche 2 </B>   Liaison  <BR>
•	Le switch relais  la requête ARP dans le réseau   <BR>
•	Au cas l’adresse ne se retrouve pas dans le réseau local, on enregistre dans la trame l’adresse MAC  de la passerelle   <BR> <BR>

<B> Couche 1 </B>   Physique   <BR>
•	Transmission des bits   <BR><BR>




Les adresses IP source et destination ne sont pas modifiées au cours du transfert   <BR>
Par contre Les adresses MAC source et destination  sont modifiées lors des changements de réseau   <BR> <BR>
Le routeur a une table de routage qu’il peut construire de façon statique ou de façon dynamique   <BR>
Convergence = temps écoulé entre la perte d’une route et la découverte d’une route de remplacement   <BR>
Elle dépend du protocole de routage utilise   <BR>