<h3>Basic Commands and Operations</h3>

<hr>
Change the working directory<br>
Syntax<br>
<font color="blue">cd <i>directory</i></font><br><br>

Example<br>
<font color="blue">[eninam@localhost ~]$ cd /home/eninam</font>

<hr>
Display the working directory<br>
Syntax<br>
<font color="blue">[root@lab ~]# pwd</font>	


<hr>	
Display a line of text<br>

<font color="blue">[eninam@localhost ~]$ echo <i>text</i></font><br>
Example	<br>
<font color="blue">[eninam@localhost ~]$ echo MON TEXTE</font>

<hr>
Time an operation<br><br>
Syntax<br>
<font color="blue">time <i>command</i></font><br>
Example<br>
<font color="blue">[eninam@localhost ~]$ time pwd</font>


<hr>
Terminate the shell	<br>
<font color="blue">[eninam@localhost ~]$ exit</font><br>
<font color="blue">[eninam@localhost ~]$ logout </font><br><br>


<font color="blue">[root@lab ~]# hostname</font> show PC name<br>
<font color="blue">[root@lab ~]# hostname <i>name</i></font> change PC name temporary<br>
<font color="blue">[root@lab ~]# reboot</font> restart machine<br>
<font color="blue">[root@lab ~]# hostnamectl set-hostname <i>hostname</i></font> Change System Host name stored in /etc/hostname<br><br>


<h4>Shutdown System</h4>

<font color="blue">[root@lab ~]# shutdown –<i>option</i> <i>time</i></font><a target="_blank" href="index.php?doc=/DATA/OS/redhat/cmd/shutdown"> [+]</a><br>
<font color="blue">[root@lab ~]# init 0</font>

<h4>Time</h4>

<font color="blue">[root@lab ~]# date</font> display date<br>
<font color="blue">[root@lab ~]# cal</font>  display calendar<br>
<font color="blue">[root@lab ~]# timedatectl</font> display time settings<br>
<font color="blue">[root@lab ~]# timedatectl set-time <i>YYYY</i>-<i>MM</i>-<i>DD</i></font> Change the Current Date (root)<br>
<font color="blue">[root@lab ~]# timedatectl set-time 2013-06-02</font> Change the Current Date (root)<br>
<font color="blue">[root@lab ~]# timedatectl set-time <i>HH</i>:<i>MM</i>:<i>SS</i></font> Changing the Current Time (root)<br>
<font color="blue">[root@lab ~]# timedatectl set-ntp true</font> Activate NTP Client<br>
<font color="blue">[root@lab ~]# timedatectl set-ntp false</font> Deactivate NTP Client<br>


<h4>Keyboard</h4>
Change Keyboard Language<br><br>

<font color="blue">setxkbmap <i>lang</i></font><br>
lang options<br>
<font color="red">fr</font>  French<br>
<font color="red">us</font> US English <br><br>


Change Keyboard Language<br>
<font color="blue">loadkeys <i>lang</i></font>   use only on virtual consoles (work environment)



<h4>Language</h4>
Change system language <br>
Syntax<br>
<font color="blue">localectl set-locale <i>language-code</i></font><br><br>

Example<br>
<font color="blue">[root@localhost eninam]# localectl set-locale LANG=fr_FR.utf8</font> <br><br>


Language selection for a command<br>
Example<br>
<font color="blue">[eninam@localhost ~]$ LANG=fr_FR.utf8 cal</font> Display calendar in french<br><br>

<hr>
<font color="blue">[root@localhost eninam]# clear</font> erase shell prompt <br><br>
<font color="blue">[root@localhost eninam]# history</font> show user recently used commands <br><br>




