
<h3>Scheduling Recurring Jobs with Cron</h3>

<h4>Service</h4>
crond  daemon is installed as part of the cronie package<br>

<h4>Commands</h4>
<font color="blue">crontab –l</font> show configurations<br>
<font color="blue">crontab –e</font> edit<br><br>


<h4>Files</h4>
<font color="blue">/etc/crontab</font> Cron Configuration File. We must not edit it with Text Editor but with contab -e command


<h4>Editing Tasks</h4>

<font color="blue">crontab –e</font> edit<br><br>

<i>min</i> <i>hour</i> <i>month_day</i> <i>month</i> <i>week_day</i> <i>username</i> <i>command</i><br><br>
NB: for unspecified setting we note simply x<br>
Exemple:<br>
0 5 * * * fsck.ext4 –pc /dev/sda1<br>

* est utilise pour ne pas specifier de parametres