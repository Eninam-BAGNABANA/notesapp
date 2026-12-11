<h3>Joining Files by Field with join</h3>

<p>The join command combines two files by matching the contents of specified fields within
the files. Fields are typically space-separated entries on a line. However, you can specify
another character as the field separator with the -t char option, where char is the character
you want to use. You can cause join to ignore case when performing comparisons by using the -i option.</p>

<p>The effect of join may best be understood through a demonstration. Consider Listing
1.1 and Listing 1.2, which contain data on telephone numbers. Listing 1.1 shows the names
associated with those numbers, and Listing 1.2 shows whether the numbers are listed or unlisted.</p>

Listing 1.1: Demonstration file containing telephone numbers and names<br>
555-2397 Beckett, Barry<br>
555-5116 Carter, Gertrude<br>
555-7929 Jones, Theresa<br>
555-9871 Orwell, Samuel<br><br>

Listing 1.2: Demonstration file containing telephone number listing status<br>
555-2397 unlisted<br>
555-5116 listed<br>
555-7929 listed<br>
555-9871 unlisted<br><br>

You can display the contents of both files using join:<br>

<font color="blue">[root@lab ~]# join listing1.1.txt listing1.2.txt</font><br><br> 
555-2397 Beckett, Barry unlisted<br>
555-5116 Carter, Gertrude listed<br>
555-7929 Jones, Theresa listed<br>
555-9871 Orwell, Samuel unlisted<br>

<p>By default, join uses the first field as the one to match across files. Because Listing 1.1
and Listing 1.2 both place the phone number in this field, it’s the key field in the output.
You can specify another field by using the -1 or -2 option to indicate the join field for
the fi rst or second file, respectively.</p>

For example, type join -1 3 -2 2 cameras.txt lenses.txt to join using the third field in cameras.txt and the second field in lenses.
txt. The -o FORMAT option enables more complex specifications for the output fi le’s format.
You can consult the man page for join for even more details.
The join command can be used at the core of a set of simple customized databasemanipulation
tools using Linux text-manipulation commands. It’s very limited by itself,
though. For instance, it requires its two files to have the same ordering of lines. (You can use the sort command to ensure this is so.)</p>