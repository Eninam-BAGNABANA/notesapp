<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 04 : Quizz</h3>

<?php  $i=0; ?>
<h4>Question <?php $i++; echo "$i"   ?></h4>

<p>Which of the following directories would typically not be mounted on its own dedicated device?</p>

A- /etc<br>
B- /boot<br>
C- /home<br>
D- /usr<br><br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">
A. The /etc/ directory contains configuration files that are needed while your server boots. Putting /etc on a dedicated device would make your server unbootable.

</font><br><br>';     }   ?>



<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which command enables you to show all files in the current directory so that the newest files are listed last?</p>

a. ls -lRt<br>
b. ls -lrt<br>
c. ls -alrt<br>
d. ls -alr<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
C. The option -a shows hidden files, -l gives a long listing, -t sorts on modification time, which by default shows newest files first, and -r reverts the sorting so that newest files are shown last.

</font><br><br>';     }   ?>



<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which command enables you to rename the file myfile to mynewfile?</p>
a. mv myfile mynewfile<br>
b. rm myfile mynewfile<br>
c. rn myfile mynewfile<br>
d. ren myfile mynewfile<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
A. The mv command enables you to move files and rename files.
</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4><p></p><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<h4>Question <?php $i++; echo "$i"   ?></h4><p></p><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">

</font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=03/04-QCM/exo&mode=on">+ </a>Correction<BR>

<br><br>