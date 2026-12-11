<h3>grep</h3>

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
<font color="blue">[root@lab ~]# grep ^<i>var</i>$ <i>file</i></font> lines which countains only var<br><br>