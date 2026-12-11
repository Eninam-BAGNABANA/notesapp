<h4>Displaying Files in Octal with od</h4>
<p>Some files aren’t easily displayed in ASCII. For example, most graphics files, audio files,
and so on use non-ASCII characters that look like gibberish. Worse, these characters can
do strange things to your display if you try to view such a fi le with cat or a similar tool.
For instance, your font may change, or your console may begin beeping uncontrollably.
Nonetheless, you may sometimes want to display such fi les, particularly if you want to
investigate the structure of a data file.</p>

In such a case, od (whose name stands for octal dump) can help. It displays a file in an
unambiguous format—octal (base 8) numbers by default. For instance, consider Listing 1.2
as parsed by od:

$ od listing1.2.txt
0000000 032465 026465 031462 033471 072440 066156 071551 062564
0000020 005144 032465 026465 030465 033061 066040 071551 062564
0000040 005144 032465 026465 034467 034462 066040 071551 062564
0000060 005144 032465 026465 034071 030467 072440 066156 071551
0000100 062564 005144
0000104


<h4>Sorting Files with sort</h4>
Sometimes you’ll create an output fi le that you want sorted. To do so, you can use a
command that’s called, appropriately enough, sort. This command can sort in several
ways, including the following:
Ignore Case Ordinarily, sort sorts by ASCII value, which differentiates between uppercase
and lowercase letters. The -f or --ignore-case option causes sort to ignore case.
Month Sort The -M or --month-sort option causes the program to sort by three-letter
month abbreviation (JAN through DEC).
Numeric Sort You can sort by number by using the -n or --numeric-sort option.
Reverse Sort Order The -r or --reverse option sorts in reverse order.
Sort Field By default, sort uses the fi rst field as its sort fi eld. You can specify another fi eld
with the -k field or --key=field option. (The field can be two numbered fi elds separated
by commas, to sort on multiple fields.)
As an example, suppose you wanted to sort Listing 1.1 by first name. You could do so
like this:
$ sort -k 3 listing1.1.txt
555-2397 Beckett, Barry
555-5116 Carter, Gertrude
555-9871 Orwell, Samuel
555-7929 Jones, Theresa
The sort command supports a large number of additional options, many of them quite
exotic. Consult sort’s man page for details.


<h4>Breaking a File into Pieces with split</h4>
The split command can split a fi le into two or more fi les. Unlike most of the
text-manipulation commands described in this chapter, this command requires you to enter
an output fi lename or, more precisely, an output fi lename prefi x, to which is added an alphabetic
code. You must also normally specify how large you want the individual fi les to be:
Split by Bytes The -b size or --bytes=size option breaks the input fi le into pieces of
size bytes. This option can have the usually undesirable consequence of splitting the fi le
mid-line.
Split by Bytes in Line-Sized Chunks You can break a fi le into fi les of no more than a
specifi ed size without breaking lines across fi les by using the -C=size or --line-bytes=size
option. (Lines will still be broken across fi les if the line length is greater than size.)
Split by Number of Lines The -l lines or --lines=lines option splits the fi le into
chunks with no more than the specifi ed number of lines.
As an example, consider breaking Listing 1.1 into two parts by number of lines:
$ split -l 2 listing1.1.txt numbers
The result is two fi les, numbersaa and numbersab, which together hold the original contents
of listing1.1.txt.
If you don’t specify any defaults (as in split listing1.1.txt), the result is output
fi les split into 1,000-line chunks, with names beginning with x (xaa, xab, and so on). If you
don’t specify an input fi lename, split uses standard input.


<h4>Translating Characters with tr</h4>
The tr command changes individual characters from standard input. Its syntax is as follows:
tr [options] SET1 [SET2]
You specify the characters you want replaced in a group (SET1) and the characters with
which you want them to be replaced as a second group (SET2). Each character in SET1 is
replaced with the one at the equivalent position in SET2. Here’s an example using Listing 1.1:


$ tr BCJ bc < listing1.1.txt<br>
555-2397 beckett, barry<br>
555-5116 carter, Gertrude<br>
555-7929 cones, Theresa<br>
555-9871 Orwell, Samuel<br>

<p>The tr command relies on standard input, which is the reason for the input
redirection (<) in this example. This is the only way to pass the command a file.</p>

<p>This example translates some, but not all, of the uppercase characters to lowercase. Note
that SET2 in this example was shorter than SET1. The result is that tr substitutes the last
available letter from SET2 for the missing letters. In this example, the J in Jones became a c.
The -t or --truncate-set1 option causes tr to truncate SET1 to the size of SET2 instead.
Another tr option is -d, which causes the program to delete the characters from SET1.
When using -d, you omit SET2 entirely.</p>

<p>The tr command also accepts a number of shortcuts, such as [:alnum:] (all numbers
and letters), [:upper:] (all uppercase letters), [:lower:] (all lowercase letters), and
[:digit:] (all digits). You can specify a range of characters by separating them with dashes
(-), as in A-M for characters between A and M, inclusive. Consult tr’s man page for a complete
list of these shortcuts.</p>



<h4>Converting Spaces to Tabs with unexpand</h4>
The unexpand command is the logical opposite of expand; it converts multiple spaces to
tabs. This can help compress the size of fi les that contain many spaces and can be helpful if
a fi le is to be processed by a utility that expects tabs in certain locations.
Like expand, unexpand accepts the -t num or --tabs=num option, which sets the tab
spacing to once every num characters. If you omit this option, unexpand assumes a tab stop
every eight characters.
Deleting Duplicate Lines with uniq
The uniq command removes duplicate lines. It’s most likely to be useful if you’ve sorted
a fi le and don’t want duplicate items. For instance, suppose you want to summarize
Shakespeare’s vocabulary. You might create a fi le with all of the Bard’s works, one word
per line. You can then sort this fi le using sort and pass it through uniq. Using a shorter
example fi le containing the text to be or not to be, that is the question (one word
per line), the result looks like this:
$ sort shakespeare.txt | uniq
be
is
not
or
question

that
the
to
Note that the words to and be, which appeared in the original fi le twice, appear only
once in the uniq-processed version.

File-Formatting Commands
The next three commands—fmt, nl, and pr—reformat the text in a fi le. The fi rst of these
is designed to reformat text fi les, such as when a program’s README documentation fi le uses
lines that are too long for your display. The nl command numbers the lines of a fi le, which
can be helpful in referring to lines in documentation or correspondence. Finally, pr is a
print-processing tool; it formats a document in pages suitable for printing.
Reformatting Paragraphs with fmt
Sometimes text fi les arrive with outrageously long line lengths, irregular line lengths, or
other problems. Depending on the diffi culty, you may be able to cope simply by using
an appropriate text editor or viewer to read the fi le. If you want to clean up the fi le a bit,
though, you can do so with fmt. If called with no options (other than the input fi lename, if
you’re not having it work on standard input), the program attempts to clean up paragraphs,
which it assumes are delimited by two or more blank lines or by changes in indentation.
The new paragraph formatting defaults to paragraphs that are no more than 75 characters
wide. You can change this with the -width, -w width, and --width=width options, which
set the line length to width characters.

Numbering Lines with nl
As described earlier, in “Combining Files with cat,” you can number the lines of a fi le
with that command. The cat line-numbering options are limited, though, if you need to
do complex line numbering. The nl command is the tool to use in this case. In its simplest
form, you can use nl alone to accomplish much the same goal as cat -b achieves: numbering
all the non-blank lines in a fi le. You can add many options to nl to achieve various
special effects:
Body Numbering Style You can set the numbering style for the bulk of the lines with the
-b style or --body-numbering=style option, where style is a style format code, described
shortly.
Header and Footer Numbering Style If the text is formatted for printing and has
headers or footers, you can set the style for these elements with the -h style or --headernumbering=
style option for the header and -f style or --footer-numbering=style option
for the footer.
Page Separator Some numbering schemes reset the line numbers for each page. You can
tell nl how to identify a new page with the -d=code or --section-delimiter=code option,
where code is a code for the character that identifi es the new page.

Line-Number Options for New Pages Ordinarily, nl begins numbering each new page
with line 1. If you pass the -p or --no-renumber option, though, it doesn’t reset the line
number with a new page.
Number Format You can specify the numbering format with the -n format or --numberformat=
format option, where format is ln (left justifi ed, no leading zeros), rn (right justifi
ed, no leading zeros), or rz (right justifi ed with leading zeros).
The body, header, and footer options enable you to specify a numbering style for each of
these page elements, as described in Table 1.3.

TABLE 1. 3 Styles used by nl
Style code Description
t The default behavior is to number lines that aren’t empty. You can make this
default explicit by using a style code of t.
a This style code causes all lines to be numbered, including empty lines.
n This style code causes all line numbers to be omitted, which may be
desirable for headers or footers.
pREGEXP This option causes only lines that match the specified regular expression
(REGEXP) to be numbered. Regular expressions are described later in “Using
Regular Expressions.”

As an example, suppose you’ve created a script, buggy, but you fi nd that it’s not working
as you expect. When you run it, you get error messages that refer to line numbers, so you
want to create a version of the script with lines that are numbered for easy reference. You
can do so by calling nl with the option to number all lines, including blank lines (-b a):
$ nl -b a buggy > numbered-buggy.txt
Because the input file doesn’t have any explicit page delimiters, the output
will be numbered in a single sequence. The nl command doesn’t try to
impose its own page-length limits.
The numbered-buggy.txt fi le created by this command isn’t useful as a script because of
the line numbers that begin each line. You can, however, load it into a text editor or display
it with a pager such as less to view the text and see the line numbers along with the commands
they contain.

Preparing a File for Printing with pr
If you want to print a plain-text fi le, you may want to prepare it with headers, footers, page
breaks, and so on. The pr command was designed to do this. In its most basic form, you
pass the command a fi le:
$ pr myfile.txt
The result is text formatted for printing on a line printer—that is, pr assumes an
80-character line length in a monospaced font. Of course, you can also use pr in a pipe,
either to accept input piped from another program or to pipe its output to another program.
(The recipient program might be lpr, which is used to print fi les, as described in Chapter 6,
“Confi guring the X Window System, Localization, and Printing.”)
By default, pr creates output that includes the original text with headers, which lists the
current date and time, the original fi lename, and the page number. You can tweak the output
format in a variety of ways, including the following:
Generate Multicolumn Output Passing the -numcols or --columns=numcols option
creates output with numcols columns. For example, if you typed pr -3 myfile.txt, the
output would be displayed in three columns. Note that pr doesn’t reformat text; if lines are
too long, they’re truncated or run over into multiple columns.
Generate Double-Spaced Output The -d or --double-space option causes double-spaced
output from a single-spaced fi le.
Use Form Feeds Ordinarily, pr separates pages by using a fi xed number of blank lines.
This works fi ne if your printer uses the same number of lines that pr expects. If you have
problems with this issue, you can pass the -F, -f, or --form-feed option, which causes pr
to output a form-feed character between pages. This works better with some printers.
Set Page Length The -l lines or --length=lines option sets the length of the page
in lines.

Set the Header Text The -h text or --header=text option sets the text to be displayed in
the header, replacing the fi lename. To specify a multi-word string, enclose it in quotes, as in
--header="My File". The -t or --omit-header option omits the header entirely.
Set Left Margin and Page Width The -o chars or --indent=chars option sets the left
margin to chars characters. This margin size is added to the page width, which defaults to
72 characters and can be explicitly set with the -w chars or --width chars option.
These options are just the beginning; pr supports many more options, which are
described in its man page. As an example of pr in action, consider printing a double-spaced
and numbered version of a confi guration fi le (say, /etc/profile) for your reference. You
can do this by piping together cat and its -n option to generate a numbered output, pr and
its -d option to double-space the result, and lpr to print the fi le:
$ cat -n /etc/profile | pr -d | lpr
The result should be a printout that might be handy for taking notes on the confi guration
fi le. One caveat, though: If the fi le contains lines that approach or exceed 80 characters
in length, the result can be single lines that spill across two lines. The result will be
disrupted page boundaries. As a workaround, you can set a somewhat short page length
with -l and use -f to ensure that the printer receives form feeds after each page:
$ cat -n /etc/profile | pr -dfl 50 | lpr
The pr command is built around assumptions about printer capabilities that
were reasonable in the early 1980s. It’s still useful today, but you might prefer
to look into GNU Enscript (www.codento.com/people/mtr/genscript/).
This program has many of the same features as pr, but it generates Post-
Script output that can take better advantage of modern printer features.


You can combine head with tail to display or extract portions of a file. For
instance, suppose you want to display lines 11 through 15 of a file, sample.
txt. You can extract the first 15 lines of the file with head and then display
the last five lines of that extraction with tail. The final command would be
head -n 15 sample.txt | tail -n 5.


<h3>Paging through Files with less</h3>
The less command’s name is a joke; it’s a reference to the more command, which was an
early fi le pager. The idea was to create a better version of more, so the developers called it
less (“less is more”).
The idea behind less (and more, for that matter) is to enable you to read a fi le a screen
at a time. When you type less filename, the program displays the fi rst few lines of
filename. You can then page back and forth through the file:

■ Pressing the spacebar moves forward through the file a screen at a time.<br>
■ Pressing Esc followed by V moves backward through the file a screen at a time.<br>
■ The Up and Down arrow keys move up or down through the file a line at a time.<br>
■ You can search the file’s contents by pressing the slash (/) key followed by the search
term. For instance, typing /portable finds the first occurrence of the string portable
after the current position. Typing a slash followed by the Enter key moves to the next
occurrence of the search term. Typing n alone repeats the search forward, while typing
N alone repeats the search backward.

■ You can search backward in the file by using the question mark (?) key rather than the slash key.<br>
■ You can move to a specific line by typing g followed by the line number, as in g50 to go to line 50.<br>
■ When you’re done, type q to exit from the program.<br>

<p>Unlike most of the programs described here, less can’t be readily used in a pipe, except
as the fi nal command in the pipe. In that role, though, less is very useful because it enables
you to examine lengthy output conveniently.</p>

Although less is quite common on Linux systems and is typically
configured as the default text pager, some Unix-like systems use more in
this role. Many of less’s features, such as the ability to page backward in a
file, don’t work in more.
One additional less feature can be handy: Typing h displays less’s internal help system.
This display summarizes the commands you may use, but it’s long enough that you must
use the usual less paging features to view it all! When you’re done with the help screens,
just type q as if you were exiting from viewing a help document with less. This action will
return you to your original document.


File-Summarizing Commands
The fi nal text-fi ltering commands described here are used to summarize text in one way
or another. The cut command takes segments of an input file and sends them to standard
output, while the wc command displays some basic statistics on the fi le.
Extracting Text with cut
The cut command extracts portions of input lines and displays them on standard output.
You can specify what to cut from input lines in several ways:
By Byte The -b list or --bytes=list option cuts the specified list of bytes from the input
fi le. (The format of list is described shortly.)
By Character The -c list or --characters=list option cuts the specifi ed list of characters
from the input file. In practice, this method and the by-byte method usually produce identical
results. (If the input fi le uses a multibyte encoding system, though, the results won’t be identical.)

By Field The -f list or --fields=list option cuts the specifi ed list of fi elds from the
input fi le. By default, a fi eld is a tab-delimited section of a line, but you can change the
delimiting character with the -d char, --delim=char, or --delimiter=char option, where
char is the character you want to use to delimit fi elds. Ordinarily, cut echoes lines that
don’t contain delimiters. Including the -s or --only-delimited option changes this behavior
so that the program doesn’t echo lines that don’t contain the delimiter character.
Many of these options take a list option, which is a way to specify multiple bytes, characters,
or fields. You make this specifi cation by number. It can be a single number (such as
4), a closed range of numbers (such as 2-4), or an open range of numbers (such as -4 or 4-).
In this fi nal case, all bytes, characters, or fi elds from the beginning of the line to the specifi
ed number (or from the specifi ed number to the end of the line) are included in the list.
The cut command is frequently used in scripts to extract data from some other command’s
output. For instance, suppose you’re writing a script and the script needs to know the hardware
address of your Ethernet adapter. This information can be obtained from the ifconfig
command :
$ ifconfig eth0
eth0 Link encap:Ethernet HWaddr 00:0C:76:96:A3:73
inet addr:192.168.1.3 Bcast:192.168.1.255
Mask:255.255.255.0
inet6 addr: fe80::20c:76ff:fe96:a373/64 Scope:Link
UP BROADCAST NOTRAILERS RUNNING MULTICAST MTU:1500
Metric:1
RX packets:7127424 errors:0 dropped:0 overruns:0 frame:0
TX packets:5273519 errors:0 dropped:0 overruns:0 carrier:0
collisions:0 txqueuelen:1000
RX bytes:6272843708 (5982.2 Mb) TX bytes:1082453585 (1032.3 Mb)
Interrupt:10 Base address:0xde00
Unfortunately, most of this information is extraneous for the desired purpose. The
hardware address is the 6-byte hexadecimal number following HWaddr. To extract that
data, you can combine grep (described shortly in “Using grep”) with cut in a pipe:

$ ifconfig eth0 | grep HWaddr | cut -d " " -f 11
00:0C:76:96:A3:73
Of course, in a script, you would probably assign this value to a variable or otherwise
process it through additional pipes. 
Obtaining a Word Count with wc
The wc command produces a word count (that’s where it gets its name), as well as line and
byte counts, for a file:
$ wc file.txt
308 2343 15534 file.txt

This file contains 308 lines (or more precisely, 308 newline characters), 2,343 words,
and 15,534 bytes. You can limit the output to the newline count, the word count, the byte
count, or a character count with the --lines (-l), --words (-w), --bytes (-c), or --chars
(-m) option, respectively. You can also learn the maximum line length with the --max-linelength
(-L) option.
For an ordinary ASCII file, the character and byte counts will be identical.
These values may diverge for files that use multibyte character encodings.

<h3>sed Command</h3>

<font color="blue">$ sed 's/2012/2013/' cal-2012.txt > cal-2013.txt</font><br><br>
This command processes the input file, cal-2012.txt, using sed’s s command to replace
the first occurrence of 2012 on each line with 2013. (If a single line may have more than one
instance of the search string, you must perform a global search by appending g to the command
string, as in s/2012/2013/g.) By default, sed sends the modified file to standard output,
so this example uses redirection to send the output to cal-2013.txt. The idea in this
example is to convert a file created for the year 2012 quickly so that it can be used in 2013.
If you don’t specify an input filename, sed works from standard input, so it can accept the
output of another command as its input.


<img src="/DATA/OS/LINUX/Files/ls-l.jpg">