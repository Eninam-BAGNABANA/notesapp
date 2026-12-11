#include <stdio.h>
#include <stdlib.h>

int main(int argc, char *argv[])
{
    FILE *P_FICHIER;      /* pointeur sur FILE */
  char NOM_FICHIER[30]; /* nom du fichier */

  
  printf("      https://www.facebook.com/eninamdavid.bagnabana          \n ");
  printf("            bagnadavid@gmail.com          \n  \n \n");
  
  int i=0;
  do
  {
   printf("Entrez le nom du fichier : ");
   scanf("%s", NOM_FICHIER);
   P_FICHIER = fopen(NOM_FICHIER, "w"); 
   /* ou bien */
   /* P_FICHIER = fopen(NOM_FICHIER, "r"); */
   if (!P_FICHIER) 
      {
       printf("\aERREUR: Impossible d'ouvrir le fichier: %s.\n", NOM_FICHIER);
       exit(-1);  /* Abandonner le programme en */
      }       /* retournant le code d'erreur -1 */

  

  fclose(P_FICHIER);
  }
  while (i==0);
  
  system("PAUSE");	
  return 0;
}