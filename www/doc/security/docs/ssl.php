<h3>Secure Sockets Layer (SSL)</h3>


<b>Historique</b><br>
SSL (pour l’anglais Secure Socket Layer) fut con¸cu par Netscape pour s´ecuriser les transactions
commerciales sur son navigateur Netscape Navigator 1.1, alors le leader du march´e en 1994,
en rempla¸cant http par https (avec ‘s’ pour secure). La premi`ere version, maintenant connue
sous le nom de SSLv1, de 1994 n’a pas ´et´e diffus´ee. La seconde version, SSLv2, a ´et´e diffus´ee en
novembre 1994 [HIC–95] et une impl´ementation a ´et´e int´egr´ee dans le navigateur en mars 1995.
Wagner et Goldberg [GW–96] ont trouv´e une faille de s´ecurit´e, due au g´en´erateur de
nombres pseudo-al´eatoires utilis´e, qui permettait de casser une connexion SSL en moins d’une heure.<br><br>

Netscape recruta un consultant en s´ecurit´e bien connu, Paul Kocker, pour travailler avec
Allan Freier et Phil Karlton afin de d´evelopper une nouvelle version de SSL. Cette troisi`eme
version, SSLv3 [FKK–96], est sortie fin 1995.
Microsoft a con¸cu ´egalement un protocole analogue, PCT pour Private Communicatio Technology, ´egalement en 1995 [BLSSY–95].
En mai 1996, l’Internet Engineering Task Force (IETF) a mis en place un groupe de travail
Transport Layer Security (TLS) pour standardiser les protocoles du type SSL. TLS a ´et´e publi´e
comme [RFC 2246] en janvier 1999, avec peu de diff´erences par rapport `a SSLv3.<br><br>



SSL repose  sur le  principe th´eorique suivant : cryptage des donn´ees et transmission de la cl´e `a
distance. Nous allons d´etailler dans ce chapitre les principes th´eoriques sur lesquels ces solutions
reposent puis plus en d´etail un de ces protocoles, `a savoir SSL.<br><br>