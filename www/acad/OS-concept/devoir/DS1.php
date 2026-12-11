<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Devoir</h3>



<?php
$i=0;

include ($site."/courses/OS-concept/devoir/process-01/exo.php");
include ($site."/courses/OS-concept/devoir/Schedule-01/exo.php");

?>

*******************************BON DEVOIR****************************


<hr><hr>
<a target="_blank" href ="index.php?dev=DS1&mode=on">+ </a>Correction<BR>