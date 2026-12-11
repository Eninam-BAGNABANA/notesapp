<h3>Exercise : Scheduling Tasks</h3>


<h4>PART I: Scheduling one-time tasks</h4>
script-01 create on Desktop File AT-01<br>
script-02 create on Desktop File AT-02<br>
script-03 create on Desktop File AT-03<br>
script-04 create on Desktop File AT-04<br><br>

With at create tasks which executes<br><br>

script-01 in "10 min"<br>
script-02 in "7 min"<br>
script-03 "noon +2days"<br>
script-04 "5pm november 11 2019"<br>

display at Jobs
Remove jobs of Script-03

<h4>PART II: Scheduling Recurring Jobs</h4>
<ol>
<li>Schedule a task to shutdown Machine every 01h AM<br>
<font color="blue">0 1  * * * root systemctl poweroff</font><br><br>

<li>Schedule tash to update entire OS every year at December 31, 23h59<br>
	<font color="blue">59 23 31 12 * root yum update</font><br><br>
</ol>




