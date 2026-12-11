<h3>grep Command</h3>

<h4>Description</h4>
Display lines which contains a word string

<h4>Syntax</h4>
<font color="blue">[root@lab ~]# grep <i>Options</i> <i>var</i> <i>Text-file</i></font>


<h4>Grep options</h4>
<b>-i</b> ignore uppercase<br>
<b>-v</b> lines which not contains var. Inverts the match (prints nonmatching lines)<br>
<b>-n</b> set lines numbers<br>
<b>-w</b> Forces PATTERN to match whole words only<br>
<b>-x</b> Forces PATTERN to match whole lines only<br>
<b>- A <i>n</i></b> Display n of lines after the regular expression match.<br>
<b>- B <i>n</i></b> Display n of lines before the regular expression match.<br>
-E Makes PATTERN an extended regular expression<br>
-f Obtains PATTERN from a file<br>
-m [NUM] Stops after NUM matches<br>
-R Acts recursively when searching through directories<br>
—color=[WHEN] Displays output in color; WHEN is always, auto, or never<br><br>


Insert text file with original identation

<?php
echo "<pre>" . htmlspecialchars(file_get_contents($dbrh."Files/FIlters/cmd_grep.dav")) . "</pre>";
?>