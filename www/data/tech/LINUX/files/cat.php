<h3>cat Command</h3>


<font color="blue">[user@linux ~]$ cat first.txt second.txt > combined.txt</font> : Combining Files with cat



<p>Although cat is officially a tool for combining files, it’s also commonly used to display
the contents of a short file to STDOUT. If you type only one filename as an option, cat
displays that file. This is a great way to review short files; but for long files, you’re better off
using a full-fledged pager command, such as more or less.</p>


You can add options to have cat perform minor modifi cations to the files as it combines
them:
Display Line Ends If you want to see where lines end, add the -E or --show-ends option.
The result is a dollar sign ($) at the end of each line.
Number Lines The -n or --number option adds line numbers to the beginning of every line.
The -b or --number-nonblank option is similar, but it numbers only lines that contain text.
Minimize Blank Lines The -s or --squeeze-blank option compresses groups of blank
lines down to a single blank line.
Display Special Characters The -T or --show-tabs option displays tab characters as ^I.
The -v or --show-nonprinting option displays most control and other special characters
using carat (^) and M- notations.<br><br>


The tac command is similar to cat, but it reverses the order of lines in the output:<br><br>
$ cat combined.txt
Data from first file.
Data from second file.
$
$ tac combined.txt
Data from second file.
Data from first file.
$