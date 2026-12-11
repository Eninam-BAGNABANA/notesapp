<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Quizz 01</h3>

<?php  $i=0; ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>You are looking for a variable that is set in a Bash login shell for all users. Which of the following files is the most likely location where this variable is set? (Choose two.)</p>


a. /etc/profile<br>
b. /etc/bashrc<br>
c. ~/.bash_profile<br>
d. ~/.bashrc<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
A and C. /etc/profile is the file that is processed for all users who are starting a login shell. A user-specific version exists as well, with the name ~/.bash_profile.

</font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=06/QCM-01/exo&mode=on">+ </a>Correction<BR>

<br><br>