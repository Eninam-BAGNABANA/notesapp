<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Quizz</h3>

<?php  $i=0; ?>
<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which of the following commands would only show lines in the file /etc/passwd that start with the text anna?</p>

a. grep anna /etc/passwd<br>
b. grep -v anna /etc/passwd<br>
c. grep $anna /etc/passwd<br>
d. grep ^anna /etc/passwd<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
D. When used in a regular expression, the ^ sign in front of the text you are looking for indicates that the text has to be at the beginning of the line.
</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which command was developed to show only the first ten lines in a text file?</p>

a. head<br>
b. top<br>
c. first<br>
d. cat<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
A. The head command by default shows the first ten lines in a text file.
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

<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=04/QCM-01/exo&mode=on">+ </a>Correction<BR>

<br><br>

----------------------------------------------------------
A- <br>
B- <br>
C- <br>
D- <br><br>
