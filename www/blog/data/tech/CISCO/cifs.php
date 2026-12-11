<h3>Cisco IOS File System (Cisco IFS)</h3>


<h4>Using the Cisco IOS File System (Cisco IFS)</h4>
<p>Cisco has created a file system called Cisco IFS that allows you to work with files and directories just
as you would from a Windows DOS prompt. The commands you use are <font color="blue">dir, copy, more, delete,
erase or format, cd and pwd, and mkdir and rmdir</font>.</p>


<font color="blue">LAB-R1#dir</font><br>
Directory of flash:/<br>

    3  -rw-    33591768          <no date>  c1841-advipservicesk9-mz.124-15.T1.bin<br>
    2  -rw-       28282          <no date>  sigdef-category.xml<br>
    1  -rw-      227537          <no date>  sigdef-default.xml<br><br>

64016384 bytes total (30168797 bytes free)<br><br>



<font color="blue">LAB-R1#sh file systems</font><br>
File Systems:<br><br>

       Size(b)       Free(b)      Type  Flags  Prefixes<br>
*     64016384      30168797     flash     rw  flash:<br>
         29688         23590     nvram     rw  nvram:<br>