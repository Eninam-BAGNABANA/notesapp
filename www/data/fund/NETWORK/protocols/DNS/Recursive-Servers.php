Les hôtes n'ont qu'une connaissance limitée du système des noms de domaine. Quand ils
doivent résoudre un nom, ils s'adressent à un ou plusieurs serveurs de noms dits
récursifs, c'est-à-dire qu'ils vont parcourir la hiérarchie DNS et faire suivre la requête à un
ou plusieurs autres serveurs de noms pour fournir une réponse. Les adresses IP de ces
serveurs récursifs sont souvent obtenues via DHCP ou encore configurés en dur sur la
machine hôte. Les fournisseurs d'accès à Internet mettent à disposition de leurs clients
ces serveurs récursifs. Il existe également des serveurs récursifs publics comme ceux de
Cloudflare, Yandex.DNS, Google Public DNS ou OpenNIC.


Quand un serveur DNS récursif doit trouver l'adresse IP de fr.wikipedia.org, un
processus itératif démarre pour consulter la hiérarchie DNS. Ce serveur demande aux
serveurs DNS appelés serveurs racine quels serveurs peuvent lui répondre pour la zone
org. Parmi ceux-ci, le serveur va en choisir un pour savoir quels serveurs sont capables de
lui répondre pour la zone wikipedia.org. C'est un de ces derniers qui pourra lui donner
l'adresse IP de fr.wikipedia.org. S'il se trouve qu'un serveur ne répond pas, un autre
serveur de la liste sera consulté.


Pour optimiser les requêtes ultérieures, les serveurs DNS récursifs font aussi office de
DNS cache : ils gardent en mémoire (cache) la réponse d'une résolution de nom afin de ne
pas effectuer ce processus à nouveau ultérieurement. Cette information est conservée
pendant une période nommée Time to live et associée à chaque nom de domaine.


Un nom de domaine peut utiliser plusieurs serveurs DNS. Généralement, les noms de
domaines en utilisent au moins deux : un primaire et un secondaire. Il peut y avoir
plusieurs serveurs secondaires.