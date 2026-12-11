<h3>Generating Command Lines</h3>
<p>Sometimes you’ll find yourself needing to conduct an unusual operation on your Linux
server. For instance, suppose you want to remove every fi le in a directory tree that belongs
to a certain user. With a large directory tree, this task can be daunting!
The usual file-deletion command, rm (described in more detail in Chapter 4), doesn’t
provide an option to search for and delete every file that matches a specific criterion. One
command that can do the search portion is find (also described in more detail in Chapter 4).
This command displays all of the files that match the criteria you provide. If you could
combine the output of find to create a series of command lines using rm, the task would be
solved. This is precisely the purpose of the xargs command.</p>

The xargs command builds a command from its standard input. The basic syntax for this command is as follows:
xargs [options] [command [initial-arguments]]

<p>The command is the command you want to execute, and initial-arguments is a list of
arguments you want to pass to the command. The options are xargs options; they aren’t
passed to command. When you run xargs, it runs command once for every word passed to it
on standard input, adding that word to the argument list for command. If you want to pass
multiple options to the command, you can protect them by enclosing the group in quotation
marks.</p>

<p>For instance, consider the task of deleting several files that belong to a particular user.
You can do this by piping the output of find to xargs, which then calls rm:</p>

<font color="blue">[root@lab ~]# find / -user Christine | xargs -d "\n" rm</font><br><br>

<p>The first part of this command (find / -user Christine) fi nds all of the files in directory
tree (/) and its subdirectories that belong to user Christine. (Since you are looking
through the entire directory tree, you need superuser privileges for this to work properly.)
This list is then piped to xargs, which adds each input value to its own rm command.
Problems can arise if fi lenames contain spaces because by default xargs uses both spaces
and newlines as item delimiters. The -d "\n" option tells xargs to use only newlines as
delimiters, thus avoiding this problem in this context. (The find command separates each
found filename with a newline.)</p>


<p>A tool that’s similar to xargs in many ways is the backtick (`), which is a character to
the left of the 1 key on most keyboards. The backtick is not the same as the single quote
character ('), which is located to the right of the semicolon (;) on most keyboards.
Text within backticks is treated as a separate command whose results are substituted
on the command line. For instance, to delete those user files, you can type the following command:</p>

<font color="blue">[root@lab ~]# rm `find ./ -user Christine`</font>

<p>The backtick solution works fi ne in some cases, but it breaks down in more complex
situations. The reason is that the output of the backtick-contained command is passed to
the command it precedes as if it had been typed at the shell. By contrast, when you use
xargs, it runs the command you specify (rm in these examples) once for each of the input
items. What’s more, you can’t pass options such as -d "\n" to a backtick. Thus these two
examples will work the same in many cases, but not in all of them.</p>

Use of the backtick is falling out of favor because backticks are so often
confused with single quotation marks. In several shells, you can use $()
instead. For instance, the backtick example used in the preceding example
would be changed to
# rm $(find ./ -user Christine)
This command works just as well, and it is much easier to read and
understand.