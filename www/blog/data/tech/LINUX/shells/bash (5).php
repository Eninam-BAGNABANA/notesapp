<h3>Bash</h3>

<h4>Command completion</h4>
<p>Many users find typing commands to be tedious and error-prone. This is particularly true
of slow or sloppy typists. For this reason, Linux shells include various tools that can help
speed up operations. The first of these is command completion: Type part of a command or
a filename (as an option to the command), and then press the <b>Tab key</b>. The shell tries to fill
in the rest of the command or the fi lename. If just one command or fi lename matches the
characters you’ve typed so far, the shell fills the rest of the command (or filename) for you
and adds a space after it.</p>


<p>If the characters you’ve typed don’t uniquely identify a command (or filename), the shell
fi lls in what it can and then stops. Depending on the shell and its confi guration, it may
beep. If you press the Tab key again, the system responds by displaying the possible
completions. You can then type another character or two and, if you haven’t completed the
command (or fi lename), press the Tab key again to have the process repeat.</p>


<p>The most fundamental Linux commands have fairly short names—mv, ls, set,
and so on. However, some other commands are much longer, such as traceroute or
service --status-all. Filenames can also be quite lengthy—up to 255 characters on
many fi lesystems. Thus command completion can save a lot of time when you’re typing.
It can also help you avoid typos.</p>


<h4>Shell history</h4>
<p>Another useful shell shortcut is history. The shell history keeps a record of every command
you type. If you’ve typed a long command recently and want to use it again or use a
minor variant of it, you can pull the command out of the history.</p>
<font color="blue">[root@lab ~]# history</font>

<hr>
<p>There are several rather easy methods to retrieve commands. It comes down to determining
the method you like best:</p>

<p><font color="red">Retrieve a Command</font>
The simplest way to do this is to press the Up arrow key on your
keyboard; this brings up the previous command. Pressing the Up arrow key repeatedly
moves through multiple commands so you can fi nd the one you want. If you overshoot,
press the Down arrow key to move down the history. The Ctrl+P and Ctrl+N keystrokes
double for the Up and Down arrow keys, respectively.</p>

<p><font color="red">Search for a Command</font> Press Ctrl+R to begin a backward (reverse) search, and begin
typing characters that should be unique to the command you want to fi nd. The characters
you type need not be the ones that begin the command; they can exist anywhere in the
command. You can either keep typing until you fi nd the correct command or, after you’ve
typed a few characters, press Ctrl+R repeatedly until you fi nd the one you want.</p>

<p>The Ctrl+S keystroke is used to search forward in the command history. You can press
the Ctrl+S keystroke while using the backward search. This reverses the history search from
backward to forward. If you used a backward search and have passed by what you need,
then this keystroke is useful.</p>

<p>If the Ctrl+S keystroke causes your terminal to hang, press Ctrl+Q to resume
terminal operations. To keep your terminal from hanging when Ctrl+S is
used, type stty -ixon at the command line.</p>


<p>In either event, if you can’t find the command you want or if you change your mind and
want to terminate the search, press Ctrl+G to do so.</p>

<p>Frequently, after fi nding a command in the history, you want to edit it. The bash shell,
like many shells, provides editing features modeled after those of the Emacs editor:</p>

<p>Move within the Line Press Ctrl+A or Ctrl+E to move the cursor to the start or end of
the line, respectively. The Left and Right arrow keys move within the line a character at a
time. Ctrl+B and Ctrl+F do the same, moving backward and forward within a line. Pressing
Ctrl plus the Left or Right arrow key moves backward or forward a word at a time, as does
pressing Esc and then B or F.</p>

<p>Delete Text Pressing Ctrl+D or the Delete key deletes the character under the cursor.
Pressing the Backspace key deletes the character to the left of the cursor. Pressing Ctrl+K
deletes all text from the cursor to the end of the line. Pressing Ctrl+X and then Backspace
deletes all of the text from the cursor to the beginning of the line.</p>

<p>Transpose Text Pressing Ctrl+T transposes the character before the cursor with the
character under the cursor. Pressing Esc and then T transposes the two words immediately
before (or under) the cursor.</p>

<p>Change Case Pressing Esc and then U converts text from the cursor to the end of the word
to uppercase. Pressing Esc and then L converts text from the cursor to the end of the word to
lowercase. Pressing Esc and then C converts the letter under the cursor (or the fi rst letter of
the next word) to uppercase, leaving the rest of the word unaffected.</p>

<p>Invoke an Editor You can launch a full-fl edged editor to edit a command by pressing
Ctrl+X followed by Ctrl+E. The bash shell attempts to launch the editor defi ned by the
$FCEDIT or $EDITOR environment variable, or it launches Emacs as a last resort.</p>


The history command provides an interface to view and manage the history. Typing
history alone displays all of the commands in the history (typically the latest 500
commands).
To retrieve the last command in your shell history, type !! and press Enter. This will not
only show you the command you recalled but execute it as well:
$ !!
type -a pwd
pwd is a shell builtin
pwd is /bin/pwd
$


You can execute a command by number via typing an exclamation mark followed by
its number, as in !210 to execute command 210. Typing history -c clears the history,
which can be handy if you’ve recently typed commands you’d rather not have discovered by
others, such as commands that include passwords.
The bash history is stored in the .bash_history file in your home directory. This is an
ordinary plain-text fi le, so you can view it with a text editor or a command such as less


Because your bash history is stored in a file, it can be examined by
anybody who can read that file. Some commands enable you to type
passwords or other sensitive data on the same line as the commands
themselves, which can therefore be risky. The ~/.bash_history file does
not record what you type in response to other programs’ prompts, just
what you type at the bash prompt itself. Thus, if you have a choice, you
should let commands that require passwords (or other sensitive data)
prompt you to enter this data rather than enter such information as
options to the command at the bash prompt.