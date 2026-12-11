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


<font color="blue">hostname</font> show PC name<br>
<font color="blue">hostname name</font> change PC name temporary<br>
<font color="blue">reboot</font> restart machine<br>
<font color="blue">[root@lab ~]# hostnamectl set-hostname <i>hostname</i></font> Change System Host name stored in /etc/hostname<br><br>


<h4>Shutdown System</h4>

<font color="blue">shutdown –<i>option</i> <i>time</i></font><br>
options<br>
-P power off after system down<br>
-k Doesn’t shut down; just warns<br>
-h Halts the system after shutdown<br>
-r Reboots instead of turning off the system<br>
-F Forces a file system check on reboot<br>
-n Kills all processes quickly (not recommended)<br>
-t SECS Sends a shutdown message but delays shutdown by x seconds<br><br>
 
time<br>
■ now<br>
■ +m (minutes)<br>
■ hh:mm (hours and minutes)<br>



<h4>Time</h4>

<font color="blue">[eninam@localhost ~]$ date</font> display date<br>
<font color="blue">[eninam@localhost ~]$ cal</font>  display calendar<br>
<font color="blue">[eninam@localhost ~]$ timedatectl</font> display time settings<br>
<font color="blue">~]# timedatectl set-time 2013-06-02</font> Change the Current Date (root)<br>
<font color="blue">timedatectl set-time <i>HH</i>:<i>MM</i>:<i>SS</i></font> Changing the Current Time (root)<br>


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




