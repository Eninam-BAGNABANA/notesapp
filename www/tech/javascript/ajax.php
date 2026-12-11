<h3>AJAX</h3>

Concrètement, à quoi peut servir l'AJAX ? Le rafraîchissement complet de la page n'est-il pas plus simple ? Eh bien, cela dépend
des cas d'application !
Prenons l'exemple du Site du Zéro ! Ce site a recours à l'AJAX pour plusieurs de ses technologies, nous allons parler de deux
d'entre elles et expliquer pourquoi nous avons besoin de l'AJAX pour les faire fonctionner correctement :

<p>L’auto-complétion ! Lorsque vous recherchez un membre et que vous tapez les premières lettres de son pseudo dans le
formulaire prévu à cet effet, vous obtenez une liste des membres dont le pseudo commence par les caractères que vous
avez spécifiés. Ce système requiert de l'AJAX pour la simple et bonne raison qu'il faut demander au serveur de chercher
les membres correspondant à la recherche, et ce sans recharger la page, car les caractères entrés seraient alors perdus et
l'ergonomie serait plus que douteuse.</p>

<p>La sauvegarde automatique des textes ! Le Site du Zéro intègre un outil très pratique : tout texte écrit sur un cours, une
news, ou même un simple message sur le forum, est sauvegardé à intervalles réguliers dans une sorte de bloc-notes.
Cette sauvegarde doit se faire de manière transparente afin de ne pas gêner le rédacteur. Le rechargement complet d'une
page Web n'est donc pas envisageable. C'est donc là qu'intervient l'AJAX en permettant à votre navigateur d'envoyer
tout votre texte au serveur sans vous gêner.</p>