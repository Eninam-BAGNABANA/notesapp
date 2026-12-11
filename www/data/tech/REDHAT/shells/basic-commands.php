<h3>Basic Commands and Operations</h3>


<table>
  <tr> <td><text ID="cmd">[root@lab ~]# ls</text>  </td><td>&nbsp; &nbsp;  </td> <td>List the contents of the current directory  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# dir</text>  </td><td>  </td> <td>List the contents of the current directory  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# ls -l</text>  </td> <td>  </td><td>List the contents of the current directory as well as the properties  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# ll</text>  </td> <td>  </td> <td>List the contents of the current directory as well as the properties  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# vdir</text>  </td> <td>  </td> <td>List the contents of the current directory as well as the properties  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# cd <i>directory</i></text>  </td> <td>  </td> <td>Change the working directory  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# pwd</text>  </td> <td>  </td> <td>Display the working directory  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# echo <i>text</i></text>  </td> <td>  </td> <td>Display a line of text  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]#  echo $PATH</text>  </td> <td>  </td> <td>Display a variable  </td></tr>
</table>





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

<table>
  <tr> <td><text ID="cmd">[root@lab ~]# date</text>  </td> <td>&nbsp; &nbsp;  </td> <td>display date  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# cal</text>  </td> <td>  </td> <td>display calendar  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# cal <i>month</i> <i>year</i></text>  </td> <td>  </td> <td> display calendar  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# cal 7 2030</text>  </td> <td>  </td> <td>display 2030 July calendar  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# cal 2030</text>  </td> <td>  </td> <td>display 2030 calendar  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# timedatectl</text>  </td> <td>  </td> <td>display time settings  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# timedatectl set-time <i>YYYY</i>-<i>MM</i>-<i>DD</i></text></td><td></td><td>Change the Current Date (root)</td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# timedatectl set-time 2013-06-02</text>  </td> <td>  </td> <td>Change the Current Date (root)  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# timedatectl set-time <i>HH</i>:<i>MM</i>:<i>SS</i></text></td><td></td><td>Changing the Current Time (root)</td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# timedatectl set-ntp true</text>  </td> <td>  </td> <td>Activate NTP Client  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# timedatectl set-ntp false</text>  </td> <td>  </td> <td>Deactivate NTP Client  </td></tr>
  <tr> <td><text ID="cmd">[root@redhat ~]# timedatectl list-timezones</text>  </td> <td>  </td> <td>  </td></tr>
  <tr> <td><text ID="cmd">[root@redhat ~]# timedatectl set-timezone <i>time_zone</i></text>  </td> <td>  </td> <td>  </td></tr>
</table>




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




