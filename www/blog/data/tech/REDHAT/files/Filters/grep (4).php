<h3>Grep</h3>

<h4>Syntax</h4>
<font color="blue">grep <i>var</i> <i>file</i></font> only lines which contains var view<br><br>

<h4>Grep options</h4>
<b>-i</b> ignore uppercase<br>
<b>-v</b> lines which not contains var. Inverts the match (prints nonmatching lines)<br>
<b>-n</b> set lines numbers<br>
<b>-w</b> Forces PATTERN to match whole words only<br>
<b>-x</b> Forces PATTERN to match whole lines only<br>
<b>- A <i>n</i></b> Display n of lines after the regular expression match.<br>
<b>- B <i>n</i></b> Display n of lines before the regular expression match.<br><br>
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


<h4>Matching Using Symbols</h4>
<font color="blue">[root@lab ~]# grep ^<i>var</i> <i>file</i></font> lines which begins with var<br>
<font color="blue">[root@lab ~]# grep <i>var</i>$ <i>file</i></font> lines which ends with var<br><br>
<font color="blue">[root@lab ~]# grep ^<i>var</i>$ <i>file</i></font> If users wanted to make sure that the pattern was the only thing on a line, use both the beginning and end of line anchors<br><br>

<p>Regular expressions use a . as the unrestricted wildcard character. A regular expression of c . t will look for data containing a c, followed by anyone character, followed by a t . Examples of data that would match this regular expression's pattern a re cat. cot, and cut , but also c5t and cot.</p>


<p>If a regular expression of c.*t was used, it would match ct, cat, coat, culvert, etc.; any data that started with a c, then zero to infinitely many characters, ending with at.</p>



<p>Another type of wild card used in regular expressions is a set of acceptable characters at a specific character position. When using an unrestricted wildcard, users could not predict the character that would match the wildcard; however, if users wanted to only match the words cat.
cot, and cut. but not o d d ite m s like c5t o r cQt, replace the unrestricted wildcard with one where acceptable characters are specified. If the regular expression was changed to c[aou]t , it would be specifying that the regular expression should match patterns that start with a c , are followed by an a or an o or a u , followed by a t .</p>


<p>Multipliers are a mechanism used often with wildcards. Multipliers apply to the previous character in the regular expression. One of the more common multipliers used is * . A * , when used in a regular expression, modifies the previous character to mean zero to infinitely many of that character. If a regular expression of c . * t was used, it would match ct, cat , coat , culvert , etc.; any data that started with a c, the n zero to infinitely many characters, ending with a t .</p>

<h4>Examples</h4>
<font color="blue">[root@lab ~]# grep -v bash /etc/passwd</font><br><br>
<font color="blue">[root@lab ~]# grep -n bash /etc/passwd</font><br><br>
<font color="blue">[root@lab ~]# grep -nv bash /etc/passwd</font><br><br>
<font color="blue">[root@lab ~]# grep -x TOGO File1.csv</font> Display Lines which contains only "TOGO"<br><br>
<font color="blue">[root@lab ~]# grep ^user1 /etc/passwd </font> Display Lines begining with "user1" in /etc/passwd<br><br>
<font color="blue">[root@lab ~]# grep bash$ /etc/passwd </font> Display Users using bash as Default shell<br><br>
<font color="blue">[root@lab ~]# grep ^TOGO$ File1</font> Display Lines which contains only "TOGO"<br><br>
<font color="blue">[root@lab ~]# grep b.h /etc/passwd</font><br><br>
<font color="blue">[root@lab ~]# grep b.s /etc/passwd</font><br><br>
<font color="blue">[root@lab ~]# grep b..h /etc/passwd</font><br><br>
<font color="blue">[root@redhat ~]# grep b.* file</font><br><br>
<font color="blue">[root@redhat ~]# grep b.*h file</font><br><br>
<font color="blue">[root@redhat ~]# grep ^test$ file</font><br><br>


<h4>grep</h4>

<font color="blue">[root@lab ~]# grep <i>var</i> <i>file</i></font> only lines which contains var view<br>
options<br>


<font color="blue">[root@lab ~]# grep ^<i>var</i> <i>file</i></font> lines which begins with var<br>
<font color="blue">[root@lab ~]# grep <i>var</i>$ <i>file</i></font> lines which ends with var<br><br>
<font color="blue">[root@lab ~]# grep ^<i>var</i>$ <i>file</i></font> lines which countains only var<br><br>

If a regular expression of c.*t was used, it would match ct, cat, coat, culvert, etc.;<br>
any data that started with a c, then zero to infinitely many characters, ending with at.<br><br>


