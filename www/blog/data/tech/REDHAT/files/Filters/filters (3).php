<h3>Filtres list</h3>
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

<h4>grep</h4>

<font color="blue">[root@lab ~]# grep <i>var</i> <i>file</i></font> only lines which contains var view<br>
options<br>
-i ignore uppercase<br>
-v lines which not contains var. Inverts the match (prints nonmatching lines)<br>
-n set lines numbers<br>
-w Forces PATTERN to match whole words only<br>
-x Forces PATTERN to match whole lines only<br>
-E Makes PATTERN an extended regular expression<br>
-f Obtains PATTERN from a file<br>
-m [NUM] Stops after NUM matches<br>
-R Acts recursively when searching through directories<br>
—color=[WHEN] Displays output in color; WHEN is always, auto, or never<br><br>

<font color="blue">[root@lab ~]# grep ^<i>var</i> <i>file</i></font> lines which begins with var<br>
<font color="blue">[root@lab ~]# grep <i>var</i>$ <i>file</i></font> lines which ends with var<br><br>

If a regular expression of c.*t was used, it would match ct, cat, coat, culvert, etc.;<br>
any data that started with a c, then zero to infinitely many characters, ending with at.<br><br>


[root@redhat ~]# grep b.* file<br>
[root@redhat ~]# grep b.*h file<br>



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






