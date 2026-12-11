Using Internal and External Commands
Internal commands are, as you might expect, built into the shell. Most shells offer a similar
set of internal commands, but shell-to-shell differences do exist; consult your shell’s man
page (as described later, in “Getting Help”) for details, particularly if you’re using an exotic
shell. Internal commands you’re likely to use enable you to perform some common tasks:
Change the Working Directory Whenever you’re running a shell, you’re working in a
specifi c directory. When you refer to a fi le without providing a complete path to the fi le, the
shell works on the fi le in the current working directory. (Similar rules apply to many
programs.) The cd command changes the current working directory. For instance, typing
cd /home/sally changes to the /home/sally directory. The tilde (~) character is a useful
shortcut; it stands for your home directory, so typing cd ~ will have the same effect as cd
/home/sally if your home directory is /home/sally.
Display the Working Directory The pwd command displays (“prints” to the screen) the
current working directory.
Display a Line of Text The echo command displays the text you enter; for instance, typing
echo Hello causes the system to display the string Hello. This may seem pointless, but
it’s useful in scripts (described in Chapter 9), and it can also be a good way to review the
contents of environment variables (described later in this chapter, in “Using Environment
Variables”).

Execute a Program The exec command runs an external program that you specify, as in
exec myprog to run myprog. In most cases, this is better accomplished by typing the name of
the program you want to run. The exec command has one special feature, though: Rather
than create a new process that runs alongside the shell, the new process replaces the shell.
When the new process terminates, it’s as if you terminated the shell.

Time an Operation The time command times how long subsequent commands take to
execute. For instance, typing time pwd tells you how long the system took to execute the
pwd command. The time is displayed after the full command terminates. Three times are
displayed: total execution time (aka real time), user CPU time, and system CPU time. The
fi nal two values tell you about CPU time consumed, which is likely to be much less than the
total execution time.
Set Options In its most basic form, set displays a wide variety of options relating to bash
operation. These options are formatted much like environment variables, but they aren’t
the same things. You can pass various options to set to have it affect a wide range of shell
operations.


Terminate the Shell The exit and logout commands both terminate the shell. The exit
command terminates any shell, but the logout command terminates only login shells—that
is, those that are launched automatically when you initiate a text-mode login as opposed to
those that run in xterm windows or the like.


Some of these internal commands are duplicated by external commands that do the
same thing, but those external commands aren’t always installed on all systems. Even when
those external commands are installed, the internal command takes precedence unless you
provide the complete path to the external command on the command line, as in typing
/bin/pwd rather than pwd.