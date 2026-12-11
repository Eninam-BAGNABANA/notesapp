<h3>Shell history</h3>

<p>Another useful shell shortcut is history. The shell history keeps a record of every command
you type. If you’ve typed a long command recently and want to use it again or use a
minor variant of it, you can pull the command out of the history.</p>
<font color="blue">[root@lab ~]# history</font>


<p>The history command provides an interface to view and manage the history. Typing
history alone displays all of the commands in the history (typically <font color="red">the latest 500
commands </font>).</p>

<p>To retrieve the last command in your shell history, type !! and press Enter. This will not
only show you the command you recalled but execute it as well:</p>

$ !!<br>
type -a pwd<br>
pwd is a shell builtin<br>
pwd is /bin/pwd<br>
$<br>


<p>You can execute a command by number via typing an exclamation mark followed by
its number, as in !210 to execute command 210. </p>

<p>Typing <font color="blue">[root@lab ~]# history -c</font> clears the history,
which can be handy if you’ve recently typed commands you’d rather not have discovered by
others, such as commands that include passwords.</p>

<p>The bash history is stored in the <font color="red">.bash_history</font> file in your home directory. This is an
ordinary plain-text file, so you can view it with a text editor or a command such as less</p>


<p>Because your bash history is stored in a file, it can be examined by
anybody who can read that file. Some commands enable you to type
passwords or other sensitive data on the same line as the commands
themselves, which can therefore be risky. The <font color="red">~/.bash_history</font> file does
not record what you type in response to other programs’ prompts, just
what you type at the bash prompt itself. Thus, if you have a choice, you
should let commands that require passwords (or other sensitive data)
prompt you to enter this data rather than enter such information as
options to the command at the bash prompt.</p>