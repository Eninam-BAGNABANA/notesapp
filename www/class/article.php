<?php
class Article

{
   // VARIABLES
   private $title;

       public function __construct(string $ivar1) // CONSTRUCTOR
    {   
        $this->title = $ivar1;
    }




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
          echo '<TITLE> '.$this->title.' Techtime </TITLE>';
          echo '<script src="/func/js/date.js"></script>';
          echo '</HEAD>';
     }


          function article_page_top()  // ARTICLES
     {
          echo '<BODY >';
          echo '<TABLE width="100%"><TR>';
          echo '<TD><center><h2>'.$this->title.'</h2></center></TD> ';
          echo '<td><a target="_blank" href="https://chat.whatsapp.com/BqJJyHP1UyS4agyatyMi4q" ><IMG SRC="/front/pics/logo/whatsapp.png"></a></TD></TR></TABLE>';
     }


         function ptail()
     {
          echo '<font size="1"><text ID="bluelink">';
          echo '<hr ID="bluehr"><b>Eninam BAGNABANA &nbsp; &nbsp; | &nbsp; &nbsp; RhinoTech</b> ';
          //echo '<hr ID="bluehr"><b> &nbsp; &nbsp; | &nbsp; &nbsp; Techtime</b> ';
          echo '<b><script language="JavaScript" type="text/javascript">document.write(YEAR);</script></b> &nbsp; &nbsp; | &nbsp; &nbsp; ';
          echo '<a href="mailto:bagnadavid@outlook.fr">bagnadavid@outlook.fr</a> &nbsp; &nbsp; | &nbsp; &nbsp;';
          //echo '<a href="tel:(+228) 91 98 48 07">(+228) 91 98 48 07</a>';
          //echo '<a target="_blank" href="https://chat.whatsapp.com/BqJJyHP1UyS4agyatyMi4q" ><IMG SRC="/front/pics/logo/whatsapp.png"></a>';
          echo '</text></font></BODY></HTML>';
     }

}

?>