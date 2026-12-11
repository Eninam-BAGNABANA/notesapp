<h3>Basic Commands and Operations</h3>

<font color="blue">[root@lab ~]# ls</font> List the contents of the current directory<br><br>
<font color="blue">[root@lab ~]# dir</font> List the contents of the current directory<br><br>
<font color="blue">[root@lab ~]# ls -l</font> List the contents of the current directory as well as the properties<br><br>
<font color="blue">[root@lab ~]# ll</font> List the contents of the current directory as well as the properties<br><br>
<font color="blue">[root@lab ~]# vdir</font> List the contents of the current directory as well as the properties<br><br>



<font color="blue">[root@lab ~]# cd <i>directory</i></font> Change the working directory<br><br>
<font color="blue">[eninam@lab ~]$ cd /home/eninam</font><br><br>


<font color="blue">[root@lab ~]# pwd</font>	Display the working directory<br>

<font color="blue">[root@lab ~]# echo <i>text</i></font> Display a line of text<br><br>

<font color="blue">[root@lab ~]#  echo MON TEXTE</font><br>
<font color="blue">[root@lab ~]#  echo "BIENVENUE"</font><br>
<font color="blue">[root@lab ~]#  echo $PATH</font> Display a variable<br>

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


<font color="blue">[root@lab ~]# hostname</font> Dipslay your host machine name<br>
<font color="blue">[root@lab ~]# hostname <i>name</i></font> change your host machine name temporary<br>
<font color="blue">[root@lab ~]# reboot</font> restart machine<br>
<font color="blue">[root@lab ~]# hostnamectl set-hostname <i>hostname</i></font> Change System Host name stored in /etc/hostname<br><br>


<h4>Shutdown System</h4>

<font color="blue">[root@lab ~]# systemctl poweroff</font><br><br>
<font color="blue">[root@lab ~]# shutdown –<i>option</i> <i>time</i></font>
<a target="_blank" href="index.php?doc=/DATA/TECH/redhat/cmd/shutdown"> [+]</a><br><br>
<font color="blue">[root@lab ~]# init 0</font>

<h4>Time</h4>

<font color="blue">[root@lab ~]# date</font> display date<br>
<font color="blue">[root@lab ~]# cal</font>  display calendar<br>
<font color="blue">[root@lab ~]# cal <i>month</i> <i>year</i></font>  display calendar<br>
<font color="blue">[root@lab ~]# cal 7 2030</font>  display 2030 July calendar<br>
<font color="blue">[root@lab ~]# cal 2030</font>  display 2030 calendar<br>
<font color="blue">[root@lab ~]# timedatectl</font> display time settings<br>
<font color="blue">[root@lab ~]# timedatectl set-time <i>YYYY</i>-<i>MM</i>-<i>DD</i></font> Change the Current Date (root)<br>
<font color="blue">[root@lab ~]# timedatectl set-time 2013-06-02</font> Change the Current Date (root)<br>
<font color="blue">[root@lab ~]# timedatectl set-time <i>HH</i>:<i>MM</i>:<i>SS</i></font> Changing the Current Time (root)<br>
<font color="blue">[root@lab ~]# timedatectl set-ntp true</font> Activate NTP Client<br>
<font color="blue">[root@lab ~]# timedatectl set-ntp false</font> Deactivate NTP Client<br><br>

<font color="blue">[root@redhat ~]# timedatectl list-timezones</font><br>
<font color="blue">[root@redhat ~]# timedatectl set-timezone <i>time_zone</i></font><br><br>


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




