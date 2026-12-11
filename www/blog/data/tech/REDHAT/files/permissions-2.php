<h3>PERMISSIONS</h3>


<b>Configuration</b><br><br>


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

<font color="blue">[root@lab ~]# chmod <i>user</i>+<i>privilege</i> <i>file</i> </font> ajouter un privilege<BR>
<font color="blue">[root@lab ~]# chmod <i>user</i>-<i>privilege</i> <i>file</i> </font>retirer un privilege<BR><br>
NB: les privileges peuvent etre associés comme suit rw, rx,wx, rwx<BR><BR>

Exemple<BR>
<font color="blue">[root@lab ~]# chmod u+wx, g-w, o-wx /home/content.txt</font><BR><br>



<font color="green">Second Method</font><br><br>

<img src="/data/OS/redhat/files/permissions.jpg"><br><br>


<font color="blue">[root@lab ~]# chmod <i>ugo</i> <i>file</i></font><BR>
u represents user total<BR>
g represents group total<BR>
o represents other total<BR>
exple chmod 777 file<BR>

Options:<BR>
-R Acts recursively<BR>
-v Provides verbose output<BR><br>
