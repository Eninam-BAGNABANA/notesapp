
<h3>Exercise: Backup and Restore IOS</h3>

PV Password: lab<br><br>



R1>en<br>
Password: <br>
R1#sh flash<br>

System flash directory:<br>
File  Length   Name/status<br>
  3   33591768 c1841-advipservicesk9-mz.124-15.T1.bin<br>
  2   28282    sigdef-category.xml<br>
  1   227537   sigdef-default.xml<br>
[33847587 bytes used, 30168797 available, 64016384 total]<br>
63488K bytes of processor board System flash (Read/Write)<br><br><br>


<font color="red">Backup IOS on TFTP server</font><br><br>

<font color="blue">R1#copy flash tftp</font><br>
Source filename []? c1841-advipservicesk9-mz.124-15.T1.bin<br>
Address or name of remote host []? 192.168.1.1<br>
Destination filename [c1841-advipservicesk9-mz.124-15.T1.bin]? R1-IOS.bin<br><br>

Writing c1841-advipservicesk9-mz.124-15.T1.bin....!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
  !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
  !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
  !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
[OK - 33591768 bytes]<br><br>

33591768 bytes copied in 3.607 secs (977820 bytes/sec)<br>
R1#dir<br>
Directory of flash:/<br>

    3  -rw-    33591768          <no date>  c1841-advipservicesk9-mz.124-15.T1.bin<br>
    2  -rw-       28282          <no date>  sigdef-category.xml<br>
    1  -rw-      227537          <no date>  sigdef-default.xml<br>

64016384 bytes total (30168797 bytes free)<br><br>


<font color="red">Delete IOS on Flash</font><br><br>

R1#delete c1841-advipservicesk9-mz.124-15.T1.bin<br>
Delete filename [c1841-advipservicesk9-mz.124-15.T1.bin]?<br>
Delete flash:/c1841-advipservicesk9-mz.124-15.T1.bin? [confirm]<br><br>

R1#dir<br>
Directory of flash:/<br>

    2  -rw-       28282          <no date>  sigdef-category.xml<br>
    1  -rw-      227537          <no date>  sigdef-default.xml<br>

64016384 bytes total (63760565 bytes free)<br><br>

<font color="red">Restore IOS</font><br><br>

<font color="blue">R1#copy tftp flash</font><br>
Address or name of remote host []? 192.168.1.1<br>
Source filename []? R1-IOS.bin<br>
Destination filename [R1-IOS.bin]? <br>

Accessing tftp://192.168.1.1/R1-IOS.bin...<br>
Loading R1-IOS.bin from 192.168.1.1: !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
  !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
  !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
  !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
  !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
[OK - 33591768 bytes]<br><br>

33591768 bytes copied in 0.584 secs (6039378 bytes/sec)<br>
R1#dir<br>
Directory of flash:/<br>

    4  -rw-    33591768          <no date>  R1-IOS.bin<br>
    2  -rw-       28282          <no date>  sigdef-category.xml<br>
    1  -rw-      227537          <no date>  sigdef-default.xml<br>

64016384 bytes total (30168797 bytes free)<br>
<br><br>

<font color="red">Boot from flash R1-IOS.bin</font><br><br>

<font color="blue">R1(config)#boot system flash R1-IOS.bin</font><br>
