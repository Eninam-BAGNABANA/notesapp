<h3>Grep <text ID="stdbluelink"><a target="_blank" href="index.php?fdoc=/DATA/TECH/redhat/Files/cmd-grep"> grep Command</a></text><br></h3>

<h4>Syntax</h4>
<font color="blue">[root@lab ~]# grep <i>var</i> <i>file</i></font> only lines which contains var view<br><br>


<h4>Matching Using Symbols</h4>
<font color="blue">[root@lab ~]# grep ^<i>var</i> <i>file</i></font> lines which begins with var<br><br>
<font color="blue">[root@lab ~]# grep <i>var</i>$ <i>file</i></font> lines which ends with var<br><br>
<font color="blue">[root@lab ~]# grep ^<i>var</i>$ <i>file</i></font> If users wanted to make sure that the pattern was the only thing on a line, use both the beginning and end of line anchors<br><br>
<font color="blue">[root@lab ~]# grep ^<i>var</i>$ <i>file</i></font> lines which countains only var<br><br>

<h4>Regular Expressions</h4>

<ol>
<li><font color="red">x.x</font> : <font color="blue">Any Character</font>

<p>Regular expressions use a . as the unrestricted wildcard character. A regular expression of c . t will look for data containing a c, followed by anyone character, followed by a t . Examples of data that would match this regular expression's pattern a re cat. cot, and cut , but also c5t and cot.</p>

<li><font color="red">x.*x</font> <font color="blue">Many Characters</font>
<p>If a regular expression of c.*t was used, it would match ct, cat, coat, culvert, etc.; any data that started with a c, then zero to infinitely many characters, ending with at.</p>


<li><font color="red">x[yyyyy]x</font> <font color="blue">Specific Characters</font>
<p>Another type of wild card used in regular expressions is a set of acceptable characters at a specific character position. When using an unrestricted wildcard, users could not predict the character that would match the wildcard; however, if users wanted to only match the words cat.
cot, and cut. but not o d d items like c5t or cQt, replace the unrestricted wildcard with one where acceptable characters are specified. If the regular expression was changed to c[aou]t , it would be specifying that the regular expression should match patterns that start with a c , are followed by an a or an o or a u , followed by a t .</p>

<li>
<p>Multipliers are a mechanism used often with wildcards. Multipliers apply to the previous character in the regular expression. One of the more common multipliers used is * . A * , when used in a regular expression, modifies the previous character to mean zero to infinitely many of that character. </p>


</ol>

<h4>Examples</h4>
<font color="blue">[root@lab ~]# grep -v bash /etc/passwd</font><br><br>
<font color="blue">[root@lab ~]# grep -n bash /etc/passwd</font><br><br>
<font color="blue">[root@lab ~]# grep -x TOGO File1.csv</font> Display Lines which contains only "TOGO"<br><br>
<font color="blue">[root@lab ~]# grep ^user1 /etc/passwd </font> Display Lines begining with "user1" in /etc/passwd<br><br>
<font color="blue">[root@lab ~]# grep bash$ /etc/passwd </font> Display Users using bash as Default shell<br><br>
<font color="blue">[root@lab ~]# grep ^TOGO$ File1</font> Display Lines which contains only "TOGO"<br><br>
<font color="blue">[root@lab ~]# grep b.h /etc/passwd</font><br><br>
<font color="blue">[root@lab ~]# grep b..h /etc/passwd</font><br><br>
<font color="blue">[root@redhat ~]# grep b.* file</font><br><br>
<font color="blue">[root@redhat ~]# grep b.*h file</font><br><br>



