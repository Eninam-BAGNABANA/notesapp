

Vue d’ensemble des paramètres IPv4         
Définition des sous-réseaux 
Adresses publiques, privées et APIPA                 
Discussion : Détermination de la notation et traduction IPv4	
Discussion : Création d’un système de sous-réseau pour un nouveau bureau
Création de sur-réseaux





Les notations décimales séparées par des points sont basées sur le système des nombres décimaux, mais les ordinateurs utilisent des adresses IP binaires
Au sein d’un octet de 8 bits, chaque position de bit a une valeur décimale : 
Un bit qui est sur 0 a toujours une valeur zéro 
Un bit réglé sur 1 peut être converti en une valeur décimale 
Le bit d’ordre inférieur représente une valeur décimale de 1 
Le bit d’ordre supérieur représente une valeur décimale de 128.
Si tous les bits dans un octet sont réglés sur 1, alors la valeur décimale de l’octet est de 255, soit la valeur la plus élevée possible d’un octet :
	128 + 64 + 32 + 16 + 8 + 4 + 2 + 1


	Remarque : Cette rubrique comporte trois diapositives supplémentaires.
Traitez cette diapositive avec les stagiaires avant de cliquer sur l’animation. Insistez sur le fait que chaque bit dans un octet a une valeur spécifique. Cette valeur sera soit 0, soit la valeur associée à cette position.
La diapositive commence par une description des bits basée sur le texte et de leurs valeurs décimales. Le premier clic amène un schéma d’un octet indiquant la position de chaque bit. La position de chaque bit est importante car la valeur décimale est basée sur la position des bits, le bit le plus à gauche étant la valeur la plus élevée. Le deuxième clic ajoute les valeurs des bits dans la notation 2 de base. Faites remarquer que le bit le plus à gauche, qui est le bit 7, est le bit 2 élevé à la puissance 7 et le bit de droite, le bit 0, est le 2 élevé à la puissance 0. Le troisième clic montre la traduction binaire en décimal traduit. Le bit 2 élevé à la puissance 7 = 128 et ainsi de suite jusqu’à ce que le bit 2 soit élevé à la puissance 0 = 1. Les modifications apportées à une diapositive de texte lors du quatrième clic  décrivent le fonctionnement d’un masque de sous-réseau. Le dernier clic renvoie vers un réseau simple montrant l’adresse IP et le masque de sous-réseau.
Question
Convertissez les valeurs suivantes
 
 





Réponse


<h4>Adresses publiques, privées et APIPA</h4>

<font color="red">Publique</font>


<font color="green">
<ul>
<li>Nécessaire pour les périphériques et hôtes directement connectés à Internet 
<li>Doit être unique au monde 
<li>Routable sur Internet 
<li>Doit être assignée par l’IANA/RIR
</ul></font>


<font color="red">Privée</font>


<font color="green">
<ul>
<li>Non routable sur Internet 
<li>10.0.0.0/8 
<li>172.16.0.0/12 
<li>192.168.0.0./16
<li>Peut être assignée localement par une organisation 
<li>Doit être convertie pour accéder à Internet
</ul></font>


La plupart des stagiaires ont une compréhension de base de la façon dont les ordinateurs se connectent à Internet et de la façon dont la traduction d’adresse réseau (NAT) est utilisée. Toutefois, si vous pensez que cela est nécessaire, prenez quelques instants pour expliquer comment la NAT permet à plusieurs ordinateurs de partager une adresse IP publique. En outre, mentionnez explicitement les plages d’adresses IP privées.
Il peut être intéressant pour les stagiaires de savoir que certaines organisations privées se sont vues initialement attribuer des réseaux de classe A étendus dans l’espace d’adressage IPv4 public. Dans de nombreux cas, les parties inutilisées de ces réseaux attribués à l’origine ont été renvoyées à la Registre Internet régional (RIR) pour une réattribution.





Discussion : Détermination de la notation et traduction IPv4
Parmi les adresses suivantes, lesquelles sont avec classe et lesquelles sont sans classe ?
10.14.27.32/8 
172.16.34.22/26 
192.168.87.19 	Masque de sous-réseau 255.555.555.0 
172.16.98.23 	Masque de sous-réseau 255.240.0.0 
192.168.87.56/24 
10.17.22.99/12





Question
Combien d’hôtes disponibles sont nécessaires sur chaque sous-réseau ?
Réponse
Étant donné que chaque sous-réseau doit prendre en charge jusqu’à 700 utilisateurs et 14 imprimantes, 714 adresses utilisables doivent être disponibles sur chaque sous-réseau.
Question
Combien de bits sont nécessaires pour prendre en charge ce nombre d’hôtes ?
Réponse
Le nombre d’hôtes utilisables dépend du nombre de bits. La formule est (2^n)-2, où n représente le nombre de bits. 9 bits hôte fournissent 510 hôtes : ((2^9) – 2 = 510). Dix bits ((2 ^ 10) – 2 = 1022) fournissent jusqu’à 1022 hôtes.
Question
Quel masque de sous-réseau pour répondre à ces exigences ?
Réponse
Plusieurs masques de sous-réseau peuvent autoriser le nombre minimum de réseaux et le nombre minimum d’hôtes :
255.255.224.0 (3 bits sous-réseau, 13 bits hôte) ;
255.255.240.0 (4 bits sous-réseau, 12 bits hôte) ;
255.255.248.0 (5 bits sous-réseau, 11 bits hôte) ;
255.255.252.0 (6 bits sous-réseau, 10 bits hôte) ;




Utilisez les questions sur les diapositives afin de vous assurer que vos stagiaires comprennent l’adressage IPv4. Continuez jusqu’à la prochaine discussion lorsque vous êtes certain que les stagiaires comprennent le matériel du sujet. Utilisez le tableau blanc pour développer les questions liées à la discussion si nécessaire.
Question
Parmi les adresses suivantes, lesquelles sont avec classe et lesquelles sont sans classe ?
10.14.27.32/8 ;
172.16.34.22/26 ;
192.168.87.19              masque de sous-réseau 255.555.555.0 ;
172.16.98.23              masque de sous-réseau 255.240.0.0 ;
192.168.87.56/24 ;
10.17.22.99/12.
Réponse
10.14.27.32/8 (avec classe) ; 
172.16.34.22/26 (sans classe) ;
192.168.87.19              masque de sous-réseau 255.555.555.0 (avec classe) ;
172.16.98.23              masque de sous-réseau 255.240.0.0 (sans classe) ;
192.168.87.56/24 (avec classe) ;
10.17.22.99/12 (sans classe).
Question
Identifier l’ID réseau pour chacune des adresses suivantes.
10.25.12.100/24 ;
10.25.12.100/16 ;



---------------------------------------------------------
Combien de sous-réseaux sont nécessaires ?
Combien de bits sont nécessaires pour créer ce nombre de sous-réseaux ?
Combien d’hôtes sont nécessaires pour chaque sous-réseau ?
Combien de bits sont nécessaires pour prendre en charge ce nombre d’hôtes ?
Quel masque de sous-réseau pour répondre à ces exigences ? 



Discutez des questions figurant sur la diapositive avec les stagiaires.
Question
Combien de sous-réseaux sont nécessaires ?
Réponse
Cinq sous-réseaux sont nécessaires dans ce scénario. Parmi ceux-ci, quatre sous-réseaux sont nécessaires pour les bâtiments et un pour le centre de données. Il s’agit du nombre minimum de sous-réseaux requis par les exigences du scénario.
Question
Combien de bits sont nécessaires pour créer ce nombre de sous-réseaux ?
Réponse
Les sous-réseaux sont calculés en utilisant la formule 2^n, où n est le nombre de bits. Comme on le voit dans le tableau ci-dessous, trois bits sont nécessaires pour créer cinq sous-réseaux, parce que deux bits ne fournissent que 4 sous-réseaux et trois bits permettent la création de huit sous-réseaux. Vous devez attribuer des adresses IP aux imprimantes car elles possèdent une capacité de mise en réseau.
