<h3>Permissions</h3>

Les permissions sur les fichiers sont codés sur 3 bits<br><br>
- Le bit du poids le plus faible 2<sup>0</sup> pour le execute (x)<br>
- le bit du milieu 2<sup>1</sup> pour le write (w)<br>
- Le bit du poids fort 2<sup>2</sup> pour le read (r)<br><br>

Les permissions sur un fichier sont affichées par le output de la commande ls -l<br><br>

r = 1 x 2<sup>2</sup> = 4  <br>
w = 1 x 2<sup>1</sup> = 2  <br>
w = 1 x 2<sup>0</sup> = 1  <br>



<h4>Configuration</h4>


<table BORDER COLS=1>
	<tr>
		<td>Files privilege</td><td>Users </td>
	</tr>
	<tr>
		<td>Read r</td><td>User Owner u</td>
	</tr>
	<tr>
		<td>Write w</td><td>Group Owner g</td>
	</tr>
	<tr>
		<td>Execute x</td><td>Other o</td>
	</tr>

</table><br>

<font color="green">First Method</font><br><br>
Cette méthode consiste à ajouter ou à supprimer des permissions<br><br>

<font color="blue">[root@lab ~]# chmod <i>user</i>+<i>privilege</i> <i>file</i> </font> ajouter un privilege<BR>
<font color="blue">[root@lab ~]# chmod <i>user</i>-<i>privilege</i> <i>file</i> </font>retirer un privilege<BR><br>
NB: les privileges peuvent etre associés comme suit rw, rx,wx, rwx<BR><BR>

Exemple<BR>
<font color="blue">[root@lab ~]# chmod u+wx,g-w,o-wx /home/content.txt</font><BR><br>



<font color="green">Second Method</font><br><br>

<img src="/data/tech/redhat/files/permissions.jpg"><br><br>


<font color="blue">[root@lab ~]# chmod <i>ugo</i> <i>file</i></font><BR>
u represents user total<BR>
g represents group total<BR>
o represents other total<BR>
exple chmod 777 file<BR>


<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/Files/cmd-chmod"> [+]</a><br>