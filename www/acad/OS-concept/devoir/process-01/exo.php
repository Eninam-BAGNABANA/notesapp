<hr><h3>Exercice <?php $i++; echo "$i"   ?>:   (5 Points)</h3>


<ol>
<li>Définir un processus. Sous UNIX, Quel est le tout premier Processus? (0,5 point)
<li>Quels rôles joue le SE dans la gestion des processus (0,5 point)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
• Scheduling processes and threads on the CPUs<br>
• Creating and deleting both user and system processes<br>
• Suspending and resuming processes<br>
• Providing mechanisms for process synchronization<br>
• Providing mechanisms for process communication<br>

</font><br><br>';     }   ?>


<li>Citer et décrire les différents états d'un processus (0,5 point)
<li>Citer les gammes d'ordinateurs et 2 systèmes d'exploitation de chaque gamme (0,5 point)
<li>Définir le contexte d'un processus et donner les informations qui s'y retrouvent (1 point)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">

Le contexte d'."'".'un processus également appelé bloc de contexte ou de contrôle est une structure de données qui décrit un processus en cours d'."'".'exécution. Ce bloc est créé au même moment que le processus et il est mis à jour en grande partie lors de l'."'".'interruption du processus afin de pouvoir reprendre l'."'".'exécution du processus ultérieurement. Le contexte d'."'".'un processus comporte les informations suivantes :<br><br>

Le compteur ordinal : adresse de la prochaine instruction à exécuter par le processeur<br>
Les contenus des registres généraux : ils contiennent les résultats calculés par le processus<br>
Les registres qui décrivent l'."'".'espace qu'."'".'il occupe en mémoire centrale (l'."'".'adresse de début et de fin par exemple)<br>
Le registre variable d'."'".'état qui indique l'."'".'état du processus<br>
D'."'".'autres informations telles que la valeur de l'."'".'horloge, la priorité du processus,<br>

</font><br><br>';     }   ?>


<li>Expliquer clairement chacune des informations du contexte d'un processus (1 point)
<li>A quoi consiste le changement ou commutation de contexte? (1 point)
</ol>