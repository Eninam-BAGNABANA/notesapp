<h3>Pipes</h3>

Pipes can be used in sequences of arbitrary length:
<font color="blue">[root@lab ~]# first | second | third | fourth | fifth | sixth [...]</font><br><br>

<font color="blue">[root@lab ~]# ls /etc | head</font><br>
<font color="blue">[root@lab ~]# ls /etc/ssh | nl | tail -5</font><br>
<font color="blue">[root@lab ~]# ls /etc/ssh | tail -5 | nl</font><br>



<p>Another redirection tool often used with pipes is the tee command. This command
splits standard input so that it’s displayed on standard output and in as many fi les as you
specify. Typically, tee is used in conjunction with data pipes so that a program’s output can
be both stored and viewed immediately. For instance, to view and store the output of the
echo $PATH command, you might type this:</p>
<font color="blue">[root@lab ~]# echo $PATH | tee path.txt</font><br>
/usr/lib64/qt-3.3/bin:/usr/local/bin:/bin:/usr/bin:<br>
/usr/local/sbin:/usr/sbin:/sbin:/home/Christine/bin<br><br>

<font color="blue">[root@lab ~]# cat path.txt</font><br>
/usr/lib64/qt-3.3/bin:/usr/local/bin:/bin:/usr/bin:<br>
/usr/local/sbin:/usr/sbin:/sbin:/home/Christine/bin<br>


<p>Notice that not only were the results of the command displayed to STDOUT, but they
were also redirected to the path.txt fi le by the tee command. Ordinarily, tee overwrites
any fi les whose names you specify. If you want to append data to these files, pass the -a
option to tee.</p>