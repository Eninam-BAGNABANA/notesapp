<h3>man command</h3>

<p>To find information in man pages, you can search the mandb database by using
apropos or man -k . If the database is current, getting access to the information
you need is easy. Just type man -k , followed by the keyword you want to search for.</p>

<h4>Syntax</h4>
<font color="blue">[root@redhat ~]# man <i>options</i> <i>command</i></font><br><br><br>


<img src="/data/OS/redhat/help/man-1.png"><br>

<font color="blue">
[root@redhat ~]#  man man<br>
[root@redhat ~]#  man 1 man<br>
[root@redhat ~]#  man 6 man<br></font>
No manual entry for man in section 6<br><br>

<font color="blue">[root@redhat ~]# man 2 fork</font> fork is a system call used to make process child<br><br>

<h4>Search with man</h4>
<font color="blue">[eninam@localhost ~]$ man -k partition</font><br><br>
<font color="blue">[eninam@localhost ~]$ man -k passwd</font><br><br>


<font color="blue">[root@redhat ~]# man -k shells</font><br>
endusershell (3)     - get permitted user shells<br>
getusershell (3)     - get permitted user shells<br>
pam_shells (8)       - PAM module to check for valid login shell<br>
setusershell (3)     - get permitted user shells<br>
shells (5)           - pathnames of valid login shells<br><br>


<a target="_blank" href="index.php?doc=/DATA/OS/redhat/cmd/shutdown"> [+]</a><br>


<font color="blue">[root@redhat ~]# apropos shells</font><br>
endusershell (3)     - get permitted user shells<br>
getusershell (3)     - get permitted user shells<br>
pam_shells (8)       - PAM module to check for valid login shell<br>
setusershell (3)     - get permitted user shells<br>
shells (5)           - pathnames of valid login shells<br><br>


le numero entre () indique le type d'informations decrit dans le tableau plus haut


<h4>Update man Database</h4>
<p>To update man database after adding any new packages:</p>

<font color="blue">[root@redhat ~]# mandb</font>

<hr>
<img src="/data/OS/redhat/help/man-2.png"><br>

<a target="_blank" href="index.php?doc=/DATA/OS/redhat/cmd/man"> [+]</a><br>