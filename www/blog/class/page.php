<?php
 
 class page
 {
 	function page()
 	{}

 	function phead()
 	{
 	      echo '<!DOCTYPE html>';
          echo '<HTML lang="en" >';
          echo '<HEAD>';
          echo '<link href="/front/pics/ico/moi.ico" rel="shortcut icon" type="image/x-icon"> ';
          echo '<link rel="stylesheet" href="/front/design/design.css" type="text/css" />';
           echo '<link rel="stylesheet" href="/front/design/life-instants.css" type="text/css" />';
          echo '<TITLE> One </TITLE>';
          echo '<script src="/func/js/date.js"></script>';
          echo '</HEAD>';
    }


    function guide_phead($title)
  {
        echo '<!DOCTYPE html>';
          echo '<HTML lang="en" >';
          echo '<HEAD>';
          echo '<link href="/front/pics/ico/moi.ico" rel="shortcut icon" type="image/x-icon"> ';
          echo '<link rel="stylesheet" href="/front/design/design.css" type="text/css" />';
          echo '<TITLE>'.$title.' </TITLE>';
          echo '<script src="/func/js/date.js"></script>';
          echo '</HEAD>';
    }

 	
 	function pbody($logo)
 	{
 	     echo '<BODY >';
          echo '<TABLE width="100%"><TR>';
          echo '<TD><IMG SRC="/front/pics/logo/'.$logo.'"></TD>';
          echo '<TD></TD> ';
          echo '<TD align="right"><FONT COLOR="BLUE" SIZE="3"><script language="JavaScript" type="text/javascript">';
          //echo '     document.write(TODAY);	</script></FONT><BR /><BR />';
	        echo '</TD></TR></TABLE>';
          
 	}


  function pbody2($logo,$title) // COURSE PAGE
     {
          echo '<BODY >';
          echo '<TABLE width="100%"><TR>';
          echo '<TD><IMG SRC="/front/pics/logo/'.$logo.'"></TD>';
          echo '<TD> ';
          echo "<center><h2>$title</h2></center>";
          echo '</TD>';
          echo '<TD align="right"><FONT COLOR="BLUE" SIZE="3"><script language="JavaScript" type="text/javascript">';
          echo '     document.write(TODAY);  </script></FONT><BR /><BR />';
          echo '</TD></TR></TABLE>';
     }


     
     function ptail()
     {
          echo '<font size="1"><text ID="bluelink">';
          echo '<hr ID="bluehr"><b>Eninam BAGNABANA &nbsp; &nbsp; | &nbsp; &nbsp; Learning Notes</b> ';
          echo '<b><script language="JavaScript" type="text/javascript">document.write(YEAR);</script></b> &nbsp; &nbsp; | &nbsp; &nbsp; ';
          echo '<a href="mailto:bagnadavid@yahoo.fr">bagnadavid@yahoo.fr</a> &nbsp; &nbsp; | &nbsp; &nbsp;';
          //echo '<a href="tel:(+228) 91 98 48 07">(+228) 91 98 48 07</a>';
          echo '</text></font></BODY></HTML>';
     }
}