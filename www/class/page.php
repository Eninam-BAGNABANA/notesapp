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
          echo '<link href="/front/pics/ico/icon-one.ico" rel="shortcut icon" type="image/x-icon"> ';
          echo '<link rel="stylesheet" href="/front/design/design.css" type="text/css" />';
          echo '<link rel="stylesheet" href="/front/design/video_youtube.css" type="text/css" />';
          echo '<link rel="stylesheet" href="/front/design/tab_1.css" type="text/css" />';
          echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
          echo '<TITLE>Eninam BAGNABANA - My Notes </TITLE>';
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

 	
 	function pbody($logo) // HOMEPAGE
 	{
 	     echo '<BODY >';
          echo '<TABLE width="100%"><TR>';
          echo '<TD><IMG SRC="/front/pics/logo/'.$logo.'"></TD>';
          echo '<TD> ';
          echo '</TD>';
          echo '<TD align="right"><FONT COLOR="BLUE" SIZE="3"><script language="JavaScript" type="text/javascript">';
          echo '     document.write(TODAY);	</script></FONT><BR /><BR />';

          if (isset($_SESSION['loginok']))
               {
                    echo $_SESSION['firstname'].'&nbsp &nbsp' ;
                    echo $_SESSION['lastname'].'&nbsp &nbsp' ;
                    echo '<A HREF="any.php?action=logout">Logout</A>'.'&nbsp &nbsp';
                    echo '<a href="/user.php">My Space</a>';
               }
          
	     echo '</TD></TR></TABLE>';
     }

     function pbody2($logo,$title) // COURSE PAGE
     {
          echo '<BODY >';
          echo '<TABLE width="100%"><TR>';
          echo '<TD><IMG SRC="/front/pics/logo/'.$logo.'"></TD>';
          echo '<TD> ';
          echo "<center><h2>$title</h2></center>";
          //echo '<center>Eninam BAGNABANA</center>';
          echo '</TD>';
          echo '<TD align="right"><FONT COLOR="BLUE" SIZE="3"><script language="JavaScript" type="text/javascript">';
          echo '     document.write(TODAY);  </script></FONT><BR /><BR />';
          //echo '</TD><TD></TABLE>';
          echo '</TD></TR></TABLE>';
     }


     function pbody3($logo,$title)  // Optimize Big Logos
     {
          echo '<BODY >';
          echo '<TABLE width="100%"><TR>';
          echo '<TD><IMG height="65" width="200" SRC="/front/pics/logo/'.$logo.'"></TD>';
          echo '<TD> ';
          echo "<center><h2>$title</h2></center>";
          //echo '<center>Eninam BAGNABANA</center>';
          echo '</TD>';
          echo '<TD align="right"><FONT COLOR="BLUE" SIZE="3"><script language="JavaScript" type="text/javascript">';
          echo '     document.write(TODAY);  </script></FONT><BR /><BR />';
          echo '</TD></TR></TABLE>';
     }


function pbody34()  // Optimize Big Logos
     {
          echo '<BODY >';
          echo '<TABLE width="100%"><TR>';
          //echo '<TD><IMG height="65" width="200" SRC="/front/pics/logo/'.$logo.'"></TD>';
          echo 'notes';
          echo '<TD> ';
          //echo "<center><h2>$title</h2></center>";
          //echo '<center>Eninam BAGNABANA</center>';
          echo '</TD>';
          echo '<TD align="right"><FONT COLOR="BLUE" SIZE="3"><script language="JavaScript" type="text/javascript">';
          echo '     document.write(TODAY);  </script></FONT><BR /><BR />';
          echo '</TD></TR></TABLE>';
     }






     function pbody4($logo,$title) // COURSE PAGE
     {
          echo '<BODY >';
          echo '<TABLE width="100%"><TR>';
          echo '<TD><IMG SRC="/front/pics/logo/'.$logo.'"></TD>';
          echo '<TD> ';
          echo "<center><h2>$title</h2></center>";
          //echo '<center>Eninam BAGNABANA</center>';
          //echo '</TD>';
          //echo '<TD align="right"><FONT COLOR="BLUE" SIZE="3"><script language="JavaScript" type="text/javascript">';
          //echo '     document.write(TODAY);  </script></FONT><BR /><BR />';
          echo '</TD><TD></TABLE>';
          echo '</TD></TR></TABLE>';
     }


     function article_page_top($title)  // ARTICLES
     {
          echo '<BODY >';
          echo '<TABLE width="100%"><TR>';
          //echo '<TD><IMG height="65" width="200" SRC="/view/pics/logo/'.$logo.'"></TD>';
          echo '<TD> ';
          echo "<center><h2>$title</h2></center>";
          //echo '<center>Eninam BAGNABANA</center>';
          echo '</TD>';
          //echo '<TD align="right"><FONT COLOR="BLUE" SIZE="3"><script language="JavaScript" type="text/javascript">';
          //echo '     document.write(TODAY);  </script></FONT><BR /><BR />';
          //echo 'Email: <a href="mailto:bagnadavid@outlook.fr">bagnadavid@outlook.fr</a><br>';
          //echo 'Phone: <a href="tel:(+228) 91 98 48 07">(+228) 91 98 48 07</a>';
          echo '</TD></TR></TABLE>';
     }





     function ptail()
     {
          echo '<font size="1"><text ID="bluelink">';
          echo '<hr ID="bluehr"><b>Eninam BAGNABANA &nbsp; &nbsp; | &nbsp; &nbsp; </b> ';
          //echo '<hr ID="bluehr"><b> &nbsp; &nbsp; | &nbsp; &nbsp; Techtime</b> ';
          echo '<b><script language="JavaScript" type="text/javascript">document.write(YEAR);</script></b> &nbsp; &nbsp; | &nbsp; &nbsp; ';
          echo '<a href="mailto:bagnadavid@outlook.fr">bagnadavid@outlook.fr</a> &nbsp; &nbsp; | &nbsp; &nbsp;';
          //echo '<a href="tel:(+228) 91 98 48 07">(+228) 91 98 48 07</a>';
          echo '</text></font></BODY></HTML>';
     }
}