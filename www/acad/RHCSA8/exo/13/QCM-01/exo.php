<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Quizz</h3>

<?php  $i=0; ?>
<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which of the following statements about journald is not true?</p>

a. journald logs kernel messages.<br>
b. journald writes to the journal, which by default does not persist between boots.<br>
c. journald is a replacement of rsyslogd.<br>
d. To read files from the journal, the journalctl command is used.<br>



<?php   if ($mode=="on") { echo'<br>  <font color="blue">

C. journald is not a replacement of rsyslogd. It is an additional service that logs information to the journal. In RHEL 8, they are integrated to work together to provide you with the logging information you need.

</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p></p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p></p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p></p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p></p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p></p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=13/QCM-01/exo&mode=on">+ </a>Correction<BR>

<br><br>

----------------------------------------------------------
A- <br>
B- <br>
C- <br>
D- <br><br>
