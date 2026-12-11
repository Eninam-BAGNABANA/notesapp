A good fi rst command to try, uname, will show what operating system is being run:
$ uname
Linux
$
That’s not too interesting. You can fi nd out additional information by tacking on the -a
option to the command. Be sure to include the necessary space between the command and
the option:
$ uname -a
Linux server01.class.com 2.6.32-431.5.1.el6.x86_64 #1 SMP Wed Feb 12
00:41:43 UTC 2014 x86_64 x86_64 x86_64 GNU/Linux
$

The uname -a command provides a lot more information, including the current Linux
kernel being used (2.6.32) as well as the system’s hostname (server01.class.com). The
uname command is an external command. The shell also provides internal commands. It’s
important to know the difference between the two command types, as explained in the
next section.