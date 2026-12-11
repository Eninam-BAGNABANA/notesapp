

TD système d’exploitation N°4
1. Le carrefour ou le problème de la gestion des feux de circulation.
La circulation au carrefour de deux voies est réglée par des signaux lumineux (feu vert/
rouge). On suppose que les voitures traversent le carrefour en ligne droite et que le
carrefour peut contenir au plus une voiture à la fois.
On impose

On impose les conditions suivantes :
o toute voiture se présentant au carrefour le franchit en un temps fini,
o les feux de chaque voie passent alternativement du vert au rouge,
chaque couleur étant maintenue pendant un temps fini.
Les arrivées sur les deux voies sont réparties de façon quelconque. Le fonctionnement
de ce système peut être modélisé par un ensemble de processus parallèles :

o un processus P qui exécute la procédure Changement de commande des feux;
o un processus est associé à chaque voiture;
o le traversée du carrefour par une voiture qui circule sur la voie i (i = 1,


2) correspond à l'exécution d'une procédure Traverseei par le processus
associé à cette voiture.

On demande d'écrire le programme Changement ainsi que les procédures Traversee1 et
Traversee2.
Remarque :
Le processus P doit attendre que la voiture engagée dans le carrefour en soit sortie
avant d'ouvrir le passage sur l'autre voie.
2. L'application simple.c (Annexe 1)
· lit le flux de caractères arrivant sur l'entrée standard
· sépare les chiffres et les lettres
· effectue l'opération appropriée en fonction du type de caractère, à savoir :
o sommer les chiffres
o réaliser un spectre de fréquence pour les lettres
· affiche le résultat obtenu
Pour cela, le programme est composé de trois entités :
· un distributeur (en charge de la répartition des caractères) ;
· un additionneur (opérant sur les chiffres) ;
· un compteur (opérant sur les lettres).
Adapter simple.c pour que les fonctions d'additionneur et de compteurs soient assurées
par des processus enfants d'un processus père qui assure la fonction de distributeur. Les
communications entre les processus se font par :
par mémoire partagée.
/******************************************************************************

**
** Version initiale.
** ----------------
** Ce programme se compose de trois fonctions. La fonction de desitribution
** est chargée de lire les caractères en provenance de l'entrée standard,
** d'envoyer les chiffres à la fonction chiffre (par l'intermédiaire d'un
** appel de fonction classique) et les lettres à la fonction lettre (aussi par
** l'intermédiaire d'un appel de fonction).
** Une fois la fin de fichier atteinte, les fonctions renvoient leurs

** résultats à la fonction de distribution qui affiche ensuite les résultats.
**
**
******************************************************************************/
#include <assert.h>
#include <ctype.h>
#include <stdio.h>
#include <stdlib.h>
#include <unistd.h>

/*
** Somme des chiffres.
*/
int chiffre(int car) {

static int somme = 0 ;
if (car != EOF) {
/* Somme des chiffres. */
somme += (car - '0') ;
} else {
/* Renvoi du résultat. */
return somme ;
}
return 0 ;
}
/*
** Fréquence des lettres.
*/
int* lettre(int car) {
/* On suppose que le tableau est correctement initialisé. */
static int frequence['z' - 'a' + 1] ;
if (car != EOF) {
/* Incrément des fréquences. */
frequence [ tolower ( car ) - 'a' ] ++ ;
} else {
/* Renvoi du résultat. */
return frequence ;
}
return NULL ;
}
/*
** Distribution des caractères et affichage des résultats.
*/
void distributeur() {
int car, *frequence, i, somme ;

/* Distribution des caractères. */
do {
car = getchar() ;
if (isalpha(car) || (car == EOF)) {
frequence = lettre ( car ) ;
}
if (isdigit(car) || (car == EOF)) {
somme = chiffre(car);
}

} while(car != EOF);
/* Lecture et affichage de la somme. */
printf("Somme : %d", somme);
/* Lecture et affichage des frequences. */

for(i = 'a' ; i <= 'z' ; i ++) {
printf(" ; %c : %d", i, frequence[i - 'a']) ;
}
printf("\n");
}
/*
** Lancement de la fonction de distribution.
*/
int main(int argc, char* argv[]) {
/* Lancement du travail. */
distributeur();
/* Tout s'est bien terminé. */
exit(0);
}



