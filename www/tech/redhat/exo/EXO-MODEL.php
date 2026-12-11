<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise:</h3>

<ol>
	<li>Question 01

		<?php
          if ($mode=="on")
     	     {
               echo'ANSWER 01';
              } 
        ?>
</ol>





<?php   if ($mode=="on") { echo'  <font color="blue"></font>';     }   ?>