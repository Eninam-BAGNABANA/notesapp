<h3>Redirections</h3>

<p>if you don't want STDERR and STDOUT to both go to the same file, they can be redirected to different files by using both > and 2>. For example, to direct STDOUT to example.txt and STDERR to error.txt execute the following:</p>

sysadmin@localhost:~$ ls /fake /etc/ppp > example.txt 2> error.txt


$ echo $PATH 1> path.txt
$
$ cat path.txt
/usr/lib64/qt-3.3/bin:/usr/local/bin:/bin:/usr/bin:
/usr/local/sbin:/usr/sbin:/sbin:/home/Christine/bin
$

<h4>Redirection operators</h4>

<p> <b>></b> Creates a new file containing standard output. If the specified file
exists, it’s overwritten. No file descriptor necessary.</p>

<p> <b>>></b> Appends standard output to the existing file. If the specified file
doesn’t exist, it’s created. No file descriptor necessary.</p>

<p> <b>2></b> Creates a new file containing standard error. If the specified file
exists, it’s overwritten. File descriptor necessary.</p>

<p> <b>2>></b> Appends standard error to the existing file. If the specified file
doesn’t exist, it’s created. File descriptor necessary.</p>

<p> <b>&></b> Creates a new file containing both standard output and standard error.
If the specified file exists, it’s overwritten. No file descriptors necessary.</p>

<p> <b><</b> Sends the contents of the specified file to be used as standard input.
No file descriptor necessary.</p>

<p> <b><<</b> Accepts text on the following lines as standard input. No file
descriptor necessary.</p>

<p> <b><></b> Causes the specified file to be used for both standard input and
standard output. No file descriptor necessary.</p>


<p>A common trick is to redirect standard output or standard error to /dev/
null. This file is a device that’s connected to nothing; it’s used when you
want to get rid of data. For instance, if the whine program is generating too
many unimportant error messages, you can type <font color="blue">[root@lab ~]# whine 2> /dev/null</font> to
run it and discard its error messages.</p>


<p>One redirection operator that requires elaboration is the << operator. This operator
implements something called a here document. A here document takes text from subsequent
lines as standard input. Chances are you won’t use this redirector on the command
line. Subsequent lines are standard input, so there’s no need to redirect them. Rather, you
might use this command in a script to pass data to an interactive program. Unlike with
most redirection operators, the text immediately following the << code isn’t a fi lename;
instead, it’s a word that’s used to mark the end of input. For instance, typing someprog
<< EOF causes someprog to accept input until it sees a line that contains only the string
EOF (without even a space following it).</p>