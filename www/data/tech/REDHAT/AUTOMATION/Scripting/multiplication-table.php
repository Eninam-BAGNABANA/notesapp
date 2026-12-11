<h3>Exercice : Table de Multiplication</h3>

Ecrire un script qui demande a l'utilisateur de saisir la valeur de la table puis affiche la table de multiplication correspondante<br>



<h4>Resolution</h4>

[root@redhat ~]# mkdir SCRIPTS<br>
[root@redhat ~]# touch SCRIPTS/table<br>
[root@redhat ~]# chmod SCRIPTS/table<br>
[root@redhat ~]# vi SCRIPTS/table<br><br>

Edit and run file<br>

[root@redhat ~]# SCRIPTS/table<br><br>


Script
<hr>
# !/bin/bash<br>
echo "Saisir la table que vous voulez:"<br>
read a<br>

echo "TABLE DE MULTIPLICTION PAR $a"<br>
for b in 0 1 2 3 4 5 6 7 8 9 10 11 12<br>
do<br>
c=`expr $a \* $b`<br>
echo "$a x $b = $c"<br>
done<br>
<hr>