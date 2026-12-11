<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Quizz 01</h3>

<?php  $i=0; ?>
<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>How do you stop a script to allow a user to provide input?</p>
a. pause<br>
b. break<br>
c. read<br>
d. stop<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
C. The read statement stops a script, which allows a user to provide input. If read is used with a variable name as its argument, the user input is stored in this variable.
</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which line stores the value of the first argument that was provided when starting a script in the variable NAME?</p>

a. NAME = $1<br>
b. $1 = NAME<br>
c. NAME = $@<br>
d. NAME=$1<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
D. The first argument is referred to as $1. To store $1 in a variable with the name NAME, use the command NAME=$1. Make sure that no spaces are included, which is why answer A is incorrect.
</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What is missing in the following script at the position of the dots?<br>
<img src="EXO/19/Q-01/PIC-01.jpg">
</p>

a. in<br>
b. do<br>
c. run<br>
d. start<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
B. After stating the condition in a for loop, do is used to start the commands that need to be started when the condition is true.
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

<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=19/Q-01/exo&mode=on">+ </a>Correction<BR>

<br><br>
