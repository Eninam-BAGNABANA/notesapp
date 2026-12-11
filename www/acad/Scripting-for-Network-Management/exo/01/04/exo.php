
<h3> Exercice : Testeur de fichiers executables</h3>

Ecrire un script qui prend en argument le nom d'un fichier puis affiche si le fichier est executable ou pas<br><br>

<h4>Resolution</h4>

[root@redhat ~]# touch SCRIPTS/test <br>
[root@redhat ~]# chmod 777 SCRIPTS/testor<br><br>


Script
<hr>
#!/bin/bash<br><br>

if [ -x $1 ]<br>
then echo "YES $1 est un executable"<br>
else echo "$1 n'est pas executable"<br>
fi<br>
<hr>
