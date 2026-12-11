<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise : Scheduling Tasks</h3>


<h4>PART I: Scheduling one-time tasks</h4>
script-01 create on Desktop File AT-01<br>
script-02 create on Desktop File AT-02<br>
script-03 create on Desktop File AT-03<br>
script-04 create on Desktop File AT-04<br><br>

<ol>
<li>With at create tasks which executes
<ol>
<li>script-01 in "10 min"<br>
<li>script-02 in "7 min"<br>
<li>script-03 "noon +2days"<br>
<li>script-04 "5pm november 11 2021"<br><br><br>
</ol>

<li>display at Jobs
<li>Remove jobs of Script-03
</ol>

<h4>PART II: Scheduling Recurring Jobs</h4>
<ol>
<li>Schedule a task to shutdown Machine every 01h AM
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	<font color="blue">0 1  * * * root systemctl poweroff</font>
	</font><br><br>';     }   ?>


<li>Schedule task to update entire OS every year at December 31, 23h59
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    <font color="blue">59 23 31 12 * root yum update</font>
	</font><br><br>';     }   ?>
	
</ol>


<hr><hr>
<a target="_blank" href ="index.php?exo=12/scheduling-tasks-01/exo&mode=on">+ </a>Correction<BR>

