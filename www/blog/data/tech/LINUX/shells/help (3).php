<h3>Helping</h3>
<h4>man Utility</h4>
<p>The man utility uses the less pager by default to display information.This program
displays text a page at a time. Press the spacebar to move forward a page, Esc followed by
V to move back a page, the arrow keys to move up or down a line at a time, the slash (/)
key to search for text, and so on.</p>

<p>You aren’t stuck using the less pager with the man utility. You can change the pager by
using the -P option. For example, if you decided to use the more pager instead to look up
information on the uname command, you would type <font color="blue">man -P /bin/more uname</font> at the
shell prompt.</p>

<p>Occasionally, the problem arises where you can’t remember the exact name of a
command to look up. The man utility has an option to help you here. You can use the
-k option along with a keyword or two to search through the man pages:</p>
<font color="blue">[root@lab ~]# man -k "system information"</font><br><br> 


<p>On some older Linux distributions, you may get no results from a man
utility keyword search. This is most likely due to a missing whatis
database. The whatis database contains a short description of each man
page, and it is necessary for keyword searches. To create it or update it,
type <font color="blue">[root@lab ~]# makewhatis</font> at the prompt. You will need to do this as superuser, and
it may take several minutes to run.</p>


<font color="red">Manual sections</font><br><br>

1 Executable programs and shell commands<br>
2 System calls provided by the kernel<br>
3 Library calls provided by program libraries<br>
4 Device files (usually stored in /dev)<br>
5 File formats<br>
6 Games<br>
7 Miscellaneous (macro packages, conventions, and so on)<br>
8 System administration commands (programs run mostly or exclusively by root)<br>
9 Kernel routines<br>


<p>There are also pages specifi cally for the built-in (internal) commands called the help
pages. To read the help pages for a particular built-in command, type help command. For
instance, to get help on the pwd command, type <font color="blue">help pwd</font> at the shell prompt. To learn
more about how to use the help pages, type <font color="blue">help help</font> at the shell prompt.</p>

<p>The man pages, info pages, and help pages are usually written in a terse style. They’re
intended as reference tools, not tutorials! They frequently assume basic familiarity with the
command, or at least with Linux in general. For more tutorial information, you must look
elsewhere, such in books or on the Web.</p>
