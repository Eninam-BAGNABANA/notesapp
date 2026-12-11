<h3>Streamline Editor (sed)</h3>

<font color="blue">sed 's/<i>var1</i>/<i>var2</i>/g' <i>file</i></font> change var1 to var2 in show<br><br>
<font color="blue">sed 2q <i>file</i> </font>displays the first two lines<br><br>
<font color="blue">sed -n /<i>text</i>/p <i>file</i></font> prints all lines containing the text <br><br>
<font color="blue">sed -n /^<i>text</i>/p <i>file</i></font> Shows all lines that not contain the text <br><br>
<font color="blue">sed -n /./p <i>file</i></font> Shows all lines that contain at least one character<br><br>
<font color="blue">sed -n /\./p <i>file</i></font> Shows all lines that contain a dot<br><br>
<font color="blue">sed s/<i>text1</i>/<i>text2</i>/g <i>file</i></font> replaces the string text1 with the string text2 and writes the results to the standard output<br><br>
<font color="blue">sed -i s/<i>text1</i>/<i>text2</i>/g <i>file</i></font> Writing it to the standard output is very secure, but it doesn’t apply a single change to the file itself. If you want to do that, add the -i option to the command<br><br>



