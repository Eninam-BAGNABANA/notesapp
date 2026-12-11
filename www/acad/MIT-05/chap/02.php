<h1>Leçon1: Fondements des communications par satellite</h1>

Quand il est utilisé pour les communications, un satellite agit
comme un répéteur. Sa hauteur au-dessus la terre signifie que les
signaux peuvent être transmis sur des distances qui sont beaucoup
plus grande que la ligne de visibilité. Une station terrienne transmet
le signal jusqu'à ce satellite. Ceci est appelé le Uplink et est
transmis à une fréquence. Le satellite reçoit le signal et retransmet
sur ce qui est appelé le Downlink qui est sur une autre fréquence.

<img src="DOC/SAT-01.jpg">

Le premier satellite a été lancé en 1957 par la Russie. C’était
spoutnik 1.



Intelsat I (surnommé Early Bird pour le proverbe "The early bird
catches the worm") a été le premier satellite de communications
(commercial) à être placés en orbite géostationnaire, le 6 avril
1965.

Dans un satellite de communications, l’équipement qui fournit la
connexion entre la transmission du satellite et les antennes réceptrices
est appelé le transpondeur.

Le transpondeur forme une des parties principales de la charge utile,
l'autre étant les sous-systèmes de l'antenne.

Le données des communications passent à travers le satellite en
utilisant un chemin qui est appelé le transpondeur.

Typiquement les satellites ont entre 24 et 72 transpondeurs. Un
transpondeur seul est capable de gérer jusqu'à 155 million de bits
d'information par seconde.

Avec cette capacité immense, les satellites de la communication
d'aujourd'hui sont un moyen idéal pour transmettre et recevoir
presque tout genre de contenu - de la voix simple ou des données à la
vidéo plus complexe et intensive en bande passante, du son et du
contenu Internet.


Les premiers satellites avaient plus de 8,500 cellules solaires montées
sur la surface du satellite qui fournissaient environ 42 watts de
puissance. Aucun soutien de batterie n’était fourni dans ces satellites.

Les nouveaux satellites de communicatios ont environ 32,000 cellules
solaires montées sur la surface du satellite, et ils fournissent environ
520 watts. Une pile du cadmium de nickel est utilisée pour une
puissance auxiliaire pendant éclipses.

Une alternative était des sources de puissance nucléaire qui ont été
utilisées dans l'espace pour des buts spéciaux, mais leur usage n'a pas
progressé suffisamment pour qu’elles soient utilisées comme une
source de puissance.


L'attitude d'un satellite fait référence à son orientation dans l'espace.
Beaucoup d’équipements emportés à bord du satellite a pour but de
controller son attitude.

Le contrôle de l'attitude est nécessaire, par exemple, pour s’assurer
que ses antennes directionnelles pointent dans les directions
adéquates. Dans le cas des satellites de l'environnement de la terre,
les instruments de mesure de paramètres terrestres doivent couvrir les
régions exigées de la terre ce qui aussi exige le contrôle de l'attitude.

Plusieurs forces, appelés disturbances torques, peuvent changer
l'attitude, quelques exemples qui sont les champs gravitationnels de la
terre et de la lune, les radiations solaires, et les impacts de météorite.

Le contrôle de l'attitude ne doit pas être confondu avec maintien de le
station qui est le terme a utilisé pour maintenir un satellite dans sa
position orbitale correcte, bien que les deux soient relativement
proches.

Des capteurs infrarouges, souvent appelés détecteurs d’horizon, sont
utilisées pour détecter la position de la surface terrestre par rapport à
l’espace. Avec l'usage de quatre de ces capteurs, un pour chaque
quadrant, le centre de la terre peut être établi volontiers comme un
point de la référence.

Tout changement dans l’orientation est détecté par l’un ou l’autre des
capteurs, et un signal de contrôle correspondant est produit, lequel
active une force de restauration.

En plus d'avoir son attitude contrôlé, il est important qu'un satellite
géostationnaire soit gardé dans sa position orbitale correcte.

L'ellipticité équatoriale de la terre fait que les satellites
géostationnaires dérivent lentement le long de l’orbite, à un des deux
points stables , à 75°E et 105°W.

Pour contrecarrer ce mouvement, un composant de la vélocité dirigé
de façon opposée est donné au satellite au moyen de jets qui sont
impulsés chaques 2 ou 3 semaines.

Ceci permet au satellite de revenir à sa position initiale, venir à un
arrêt, et recommencer le mouvement le long de l’orbite jusqu'aux jets
suivants.


La correction orbitale est effectuée par ordre de la station terrestre
TT&C qui suit la position du satellite.
On utilise générallement les mêmes moteurs pour corriger La dérive
Est-ouest et nord sud que pour le contrôle de l'attitude.


Rester en position c’est seulement la moitié de la bataille. En plus, les
antennes du satellite doivent toujours être orientées sur la même
partie de la surface. Cela exige une stabilisation gyroscopique du corps
du satellite. Cela est accompli avec les gyroscopes dans une des deux
configurations:
• Spin stabilisation dans lequel le corps du satellite entier est filé,
• gyroscopes Internes

Les satellites sont sujet à de grandes variations thermiques, ils
recoivent la radiation du soleil sur un côté pendant que l’autre côté
fait face à l’espace.
De plus, la radiation thermique de la terre et l'albedo de la terre qui
est la fraction de la radiation qui tombe sur la terre et qui est renvoyé,
peut être considérable pour les satellites à basse orbite, bien qu'il soit
négligeable pour les satellites géostationnaires.
Il y’a aussi des équipements dans le satellite qui produisent de la
chaleur qui doit être refroidi. La considération la plus importante est
que le matériel du satellite doit opérer le plus possible dans un
environnement à température stable.

Pour maintenir la température constante, les appareils de chauffage
peuvent être allumés (habituellement sur ordre de la terre) pour
compenser la réduction de la chaleur qui se produit quand les
transpondeurs sont éteints.
Dans INTELSAT VI, les appareils de chauffage sont utilisés pour
maintenir la température des propulseurs.


<hr><?php  include ($dbtelecom."SATELLITE/Orbits.php");  ?>
