<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Devoir Final</h3>


<?php
$i=0;

//include ($site."/courses/OS-concept/devoir/Comp-01/exo.php");
include ($site."/courses/OS-concept/devoir/DEV-01/exo.php");
include ($site."/courses/OS-concept/devoir/DEV-02/exo.php");
include ($site."/courses/OS-concept/devoir/MEM-01/exo.php");
include ($site."/courses/OS-concept/devoir/FS-01/exo.php");
//include ($site."/courses/arch-ordi-sys/devoir/store-01/exo.php");


?>

*******************************BON DEVOIR****************************


<hr><hr>
<a target="_blank" href ="index.php?dev=IIT-L2-2019-2020-DF&mode=on">+ </a>Correction<BR>