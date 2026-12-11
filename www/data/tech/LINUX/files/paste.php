<h4>Merging Lines with paste</h4>
<p>The paste command merges files line by line, separating the lines from each file with tabs,
as shown in the following example, using Listings 1.1 and 1.2 again:</p>

<font color="blue">[root@lab ~]# paste listing1.1.txt listing1.2.txt </font><br><br>
555-2397 Beckett, Barry 555-2397 unlisted<br>
555-5116 Carter, Gertrude 555-5116 listed<br>
555-7929 Jones, Theresa 555-7929 listed<br>
555-9871 Orwell, Samuel 555-9871 unlisted<br>


<p>You can use paste to combine data from files that aren’t keyed with fields suitable for
use by join. Of course, to be meaningful, the files’ line numbers must be exactly equivalent.
Alternatively, you can use paste as a quick way to create a two-column output of
textual data; however, the alignment of the second column may not be exact if the first
column’s line lengths aren’t exactly even.</p>