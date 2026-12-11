<h3>BASH - Table de Multiplication</h3>

<hr>
# !/bin/bash<br>
echo "Saisir la table que vous voulez:"<br>
read a<br><br>

echo "TABLE DE MULTIPLICTION PAR $a"<br>
for b in $(seq 12)<br>
do<br>
c=`expr $a \* $b`<br>
echo "$a x $b = $c"<br>
done<br>
<hr>
