<h4>Command completion</h4>
<p>Many users find typing commands to be tedious and error-prone. This is particularly true
of slow or sloppy typists. For this reason, Linux shells include various tools that can help
speed up operations. The first of these is command completion: Type part of a command or
a filename (as an option to the command), and then press the <b>Tab key</b>. The shell tries to fill
in the rest of the command or the fi lename. If just one command or fi lename matches the
characters you’ve typed so far, the shell fills the rest of the command (or filename) for you
and adds a space after it.</p>


<p>If the characters you’ve typed don’t uniquely identify a command (or filename), the shell
fills in what it can and then stops. Depending on the shell and its confi guration, it may
beep. If you press the Tab key again, the system responds by displaying the possible
completions. You can then type another character or two and, if you haven’t completed the
command (or filename), press the Tab key again to have the process repeat.</p>


<p>The most fundamental Linux commands have fairly short names—mv, ls, set,
and so on. However, some other commands are much longer, such as traceroute or
service --status-all. Filenames can also be quite lengthy—up to 255 characters on
many filesystems. Thus command completion can save a lot of time when you’re typing.
It can also help you avoid typos.</p>


<p>The most popular Linux shells, including bash and tcsh, support command
and filename completion. Some older shells, though, don’t support this helpful feature.</p>