<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Quizz</h3>

<?php  $i=0; ?>
<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which command shows all service unit files on your system that are currently loaded?</p>

a. systemctl --type=service<br>
b. systemctl --type=service --all<br>
c. systemctl --list-services<br>
d. systemctl --show-units | grep services<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">

A. The --type=service argument shows all currently loaded services only.
</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What is the best solution to avoid conflicts between incompatible units?</p>
a. Nothing; the unit files have defined for themselves which units they are not compatible with.<br>
b. Disable the service using systemctl disable.<br>
c. Unmask the service using systemctl unmask.<br>
d. Mask the service using systemctl mask.<br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">
D. Masking a service makes it impossible to enable it.
</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which of the following is not a valid status for Systemd services?</p>

a. Running(active)<br>
b. Running(exited)<br>
c. Running(waiting)<br>
d. Running(dead)<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
D. Running(dead) is not a valid status for systemd services. You see (dead) for units that currently are not active.
</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which of the following is not a valid command while working with units in systemctl?</p>

a. systemctl unit start<br>
b. systemctl status -l unit<br>
c. systemctl mask unit<br>
d. systemctl disable unit<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
A. The word order is wrong. It should be systemctl start unit, not systemctl unit start.

</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p></p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p></p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=11/QCM/01&mode=on">+ </a>Correction<BR>

<br><br>

----------------------------------------------------------
A- <br>
B- <br>
C- <br>
D- <br><br>
