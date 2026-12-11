<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Quizz</h3>

<?php  $i=0; ?>
<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What type of hypervisor is ESXi?</p>
a. Type 1<br>
b. Type 2<br>
c. Linux-based<br>
d. Paravirtual<br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">A</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What is a virtual machine?</p>
a. A type of hypervisor<br>
b. An isolated container for workloads running on a hypervisor<br>
c. A shared operating system running on physical hardware<br>
d. None of the above<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">B</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Datacenters are comprised of which component(s)? (Choose all that apply.)</p>
 
a. Network<br>
b. Compute<br>
c. Storage<br>
d. Availability<br>
 

<?php   if ($mode=="on") { echo'<br>  <font color="blue">A, B, C</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What vSphere Compute feature enables vCPUs to be scheduled efficiently?</p>
 
a. Math coprocessor<br>
b. Hyperthreading<br>
c. Relaxed co-scheduling<br>
d. Distributed resource scheduler<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">C</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which two types of virtual switches are available with vSphere? (Choose two.)</p>

a. vSphere Standard Switch<br>
b. Consolidated Virtual Switch<br>
c. vSphere Enhanced Switch<br>
d. Distributed Virtual Switch<br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"> A, D</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What types of file systems are supported as virtual machine datastores? (Choose all that apply.)</p>

a. VFS<br>
b. NFS<br>
c. CIFS<br>
d. VMFS<br>
e. All of the above<br>
f. None of the above<br>
 

<?php   if ($mode=="on") { echo'<br>  <font color="blue">B, D</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What is an isolated container running an application on a hypervisor?</p>

a. A virtual container<br>
b. A virtual machine<br>
c. A datastore<br>
d. None of the above<br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">
B. A VM is a logical container housing an operating system, data, and an application.
</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What is a component of a datacenter?</p>
 
a. Network<br>
b. CPU<br>
c. Quality of service<br>
d. Availability<br>



<?php   if ($mode=="on") { echo'<br>  <font color="blue">
A. A network is a core component of a datacenter. It, along with compute and storage, form the three building blocks of a datacenter.
</font><br><br>';     }   ?>



<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Which of the following is a type 1 hypervisor?</p>

a. Workstation<br>
b. ESXi<br>
c. Fusion<br>
d. vCloud Director<br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">
 B. ESXi and ESX are type 1 hypervisors. They operate on bare metal servers abstracting physical hardware to be utilized by VMs. Type 2 hypervisors are installed on top of an operating system, not on the bare metal.

</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>What is a common business reason to virtualize?</p>

 
a. Higher total cost of ownership (TCO)<br>
b. Higher return on investment (ROI)<br>
c. Embracing leading-edge technologies<br>
d. Increased performance<br>

 
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
B. A higher return on investment (ROI) means you are getting more out of the money you are spending. VMware vSphere allows for more efficient use of resources to ensure resources purchased are utilized and not wasted.
</font><br><br>';     }   ?>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=QCM/01&mode=on">+ </a>Correction<BR>
<a target="_blank" href ="index.php?exo=QCM/02">Page Suivante</a><BR>

<br><br>


