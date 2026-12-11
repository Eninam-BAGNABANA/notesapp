<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exam Questions</h3>
<?php  $i=0; ?>

<hr><?php  include ("Exam/SIGNALS.php");  ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Instead of supplying an explicit device in /etc/fstab for mounting, what other options may be used to identify the intended partition? (Choose two.)</p>
A. LABEL<br>
B. ID<br>
C. FIND<br>
D. NAME<br>
E. UUID<br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">Answer : AE</font><br><br>';     }   ?>



<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which type of file system is created by mkfs when it is executed with the block device name only and without any additional parameters?</p>

A. XFS<br>
B. VFAT<br>
C. ext2<br>
D. ext3<br>
E. ext4<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">Correct Answer: C</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What is the process ID number of the init process on a System V init based system?</p>
A. -1<br>
B. 0<br>
C. 1<br>
D. It is different with each reboot<br>
E. It is set to the current run level<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">Correct Answer: C</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What is the first program the Linux kernel starts at boot time when using System V init?</p>

A. /lib/init.so<br>
B. /proc/sys/kernel/init<br>
C. /etc/rc.d/rcinit<br>
D. /sbin/init<br>
E. /boot/init<br><br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">Correct Answer: D</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What is the maximum niceness value that a regular user can assign to a process with the nice command when executing a new process?</p>
A. 9<br>
B. 15<br>
C. 19<br>
D. 49<br>
E. 99<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">Correct Answer: C</font><br><br>';     }   ?>



<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Instead of supplying an explicit device in /etc/fstab for mounting, what other options may be used to identify the intended partition? (Choose two.)</p>

A. LABEL<br>
B. ID<br>
C. FIND<br>
D. NAME<br>
E. UUID<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">Correct Answer: AE</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which of the following commands lists all currently installed packages when using RPM package management?</p>
A. yum --query --all<br>
B. yum --list --installed<br>
C. rpm --query --list<br>
D. rpm --list --installed<br>
E. rpm --query --all<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">Correct Answer: E</font><br><br>';     }   ?>



<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which of the following commands displays the manual page command from section 1?</p>
A. man command(1)<br>
B. man command@1<br>
C. man 1 command<br>
D. man 1.command<br>
E. man -s 1 command<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">Correct Answer: C</font><br><br>';     }   ?>





<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which of the following commands can perform searches on file contents using regular expressions?</p>
A. find<br>
B. locate<br>
C. grep<br>
D. reggrep<br>
E. pgrep<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">Correct Answer: C</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which of the following statements is correct for a command ending with an & character?</p>
A. The command’s output is redirected to /dev/null.<br>
B. The command is run in background of the current shell.<br>
C. The command’s output is executed by the shell.<br>
D. The command is run as a direct child of the init process.<br>
E. The command’s input is read from /dev/null.<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">Correct Answer: B</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>A yum repository can declare sets of related packages. Which yum command installs all packages belonging to the group admintools?</p>
A. yum pkgsel --install admintools<br>
B. yum install admintools/*<br>
C. yum groupinstall admintools<br>
D. yum taskinstall admintools<br>
E. yum collection install admintools<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">Answer : C</font><br><br>';     }   ?>



<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>





<hr>
<a target="_blank" href ="index.php?exam=QCM&mode=on">+ </a>Correction<BR>



