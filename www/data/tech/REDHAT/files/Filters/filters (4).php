<h3>Filters</h3>
Les filtres
Les filtres sont des outils qui permettent d’afficher le contenu les fichiers en filtrant les infos qu’on désire


<h4>Filtres list</h4>
<ul>
<li>grep
<li>sed
<li>tr
<li>tail
<li>head
<li>sort
<li>uniq
</ul>

<h4>tail</h4>
<font color="blue">[root@lab ~]# tail <i>file</i></font> show 10 last lines of file<br>
<font color="blue">[root@lab ~]# tail –<i>option</i> <i>file</i></font> <br>
options<br>
n var (var=number of show lines)<br>
f show lines in real time<br>



<h4>head</h4>
<font color="blue">[root@lab ~]# head <i>file</i></font> show 10 first lines of file<br>
<font color="blue">[root@lab ~]# head –<i>option</i> <i>file</i></font> <br>
options<br>
n var (var=number of show lines)<br>


<h4>tr</h4>
<font color="blue">[root@lab ~]# tr <i>arg1</i> <i>arg2</i> <i>file</i></font> change arg1 to arg2 in view<br>
<font color="blue">[student@LAB ~]$ tr  "a" "A" < FICHIER1</font><br>
[root@redhat ADMIN-JUIN-OCT]# tr "ba" "A" < File1  (b become A, a become A)<br>
[root@redhat ADMIN-JUIN-OCT]# tr "ba" "BA" < File1 (b become B, a become A)<br>
[root@redhat ADMIN-JUIN-OCT]# tr "bash" "BAS" < File1 (b become B, a become A, s become S, h become S)<br>
[root@redhat ADMIN-JUIN-OCT]# tr "bash" "BASH" < File1 (b become B, a become A, s become S, h become H)<br>
[root@redhat ADMIN-JUIN-OCT]# tr "ba" "BASH" < File1 (b become B, a become A)<br>
[root@redhat ADMIN-JUIN-OCT]# tr "ba" "xy" < File1 (b become x, a become y)<br>




<h4>sort</h4>

<font color="blue">[root@lab ~]# sort <i>file</i></font> classify lines in alphabetic order. Sorts the output of a command or file<br>
options<br>
-r inverse order.  Sorts in reverse order<br>
-n alpha-numeric order<br>
-b Ignores leading blanks<br>
-f Ignores case<br>


<h4>uniq</h4>
<font color="blue">[root@lab ~]# uniq <i>file</i></font> don’t show doubled lines Lists all the unique lines in a file or command output<br><br>


[root@redhat ~]# tac file






