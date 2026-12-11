<h1>Introduction</h1>

Le navigateur doit pouvoir exécuter des programmes
présents dans les pages web
I Ces programmes doivent pouvoir modifier le contenu de la
page (ajouter des éléments HTML, changer le CSS. . .)
I Ces programmes doivent être lancés lors de certaines
actions de l’utilisateur (clics, scroll, survol. . .)
I Le langage utilisé pour écrire ces programmes est
JavaScript.


Conçu par Brendan Eich chez Netscape en une dizaine de
jours en 1995
I Appelé d’abord « LiveScript » puis « JavaScript » pour des
raisons marketing
I Sorti avec Netscape 2.0 en mars 1996 ; grand succès,
donc Microsoft se dépêche d’implémenter sa version
(JScript) pour IE 3.0 sorti en août
I Netscape propose très rapidement (fin 1996) à l’organisme
Ecma de standardiser le langage


Standardisé par l’Ecma en 1997 sous le nom
d’ECMAScript (compromis pour éviter les problèmes de
copyright) ECMAScript est une norme, JavaScript et
JScript en sont des implémentations (c’est aussi le cas de
l’ActionScript de Flash)
I Dernière version de la norme : ECMAScript 7.0, en 2016. . .
I mais la version 6 est encore en cours d’adoption (tout ne
marche pas partout !) voir les nouveautés de la version 6
I Seul le langage est standardisé par l’Ecma, pas son
interaction avec le navigateur et le HTML, qui est
standardisé par le W3C.

Syntaxe proche du C mais concepts proches de Python
I Langage interprété, typage dynamique, orienté objet,
fonctionnel
I Dépend fortement de l’environnement d’exécution : par
exemple le langage n’a pas d’entrées/sorties standard ou
de mécanisme d’importation
I L’environnement d’exécution typique est le navigateur web


Où placer l’élément script ?
I L’élément <script> peut se placer n’importe où dans le
document
I Sa place « logique » est dans l’en-tête (élément <head>),
puisqu’il ne fait pas partie du contenu Il y a cependant
deux problèmes :
I lorsque le parseur HTML rencontre un élément script, il le
télécharge (si nécessaire) puis l’exécute, et attend qu’il soit
terminé avant de reprendre le rendu du HTML
I si le script met longtemps à être téléchargé ou exécuté,
l’internaute ne voit rien pendant ce temps
I on a souvent besoin de manipuler des éléments HTML de
la page dans les scripts ; il faut qu’ils aient déjà été créés
par le parseur HTML
I Solutions (mises en places dans les TDs suivants) :
I mettre l’élément script à la fin de la page, juste avant de
fermer le body.
I utiliser un évènement qui permet de décjencher le script
uniquement une fois le HTML complètement chargé.


Afficher des messages
I alert("Hello") ; : ouvre une boite de dialogue et met le script
en pause
I document.write("Hello") ; : écrit dans le document,
déconseillé
I console.log("Hello") ; : affiche dans la console du
navigateur, utile pour débugger



<hr><?php  include ($dbjs."JAVASCRIPT.php");  ?>