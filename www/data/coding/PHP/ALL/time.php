<h3>Time</h3>

<font color="blue">time()</font> retourne le nombre de secondes écoulées depuis le 1er Janvier 1970<br><br>


<font color="blue">checkdate($mois, $jour, $année)</font> retourne true si la date est valide (par ex pour éviter les 35 décembre)<br><br>


<font color="blue">strftime($format)</font>: pour afficher la date courante en indiquant le format sous lequel vous voulez représenter la date<br><br>


<font color="blue">strftime($format, $date)</font>: par défaut la fonction strftime()formatte la date et heure courante mais vous pouvez spécifier un second paramètre pour afficher une autre date. Ce paramètre étant exprimé en secondes depuis le 1 Janvier 1970.<br><br>


<font color="blue">date()</font> qui permet d'obtenir l'heure locale du serveur, date("d-m-Y") pour le jour pour l’heure<br>
<font color="blue">date("d-m-Y")</font> :date sous le format jour-mois-année(aa-bb-cccc)<br>
<font color="blue">date("H:i")</font>; : heure sous le format heure-minute (aa :bb)<br>
<font color="blue">date("H:i:s")</font> : heure sous le format heure-minute-seconde (aa :bb :cc)<br><br>

<p>NB: Possible to use all combinations with time codes date("d-m-Y"), date("Y-m-d"), date("dmY"), ...</p>


code for date() function<br><br>

%y -année (sur 2 chiffres) <br>
%Y -année <br>
%B -mois en toutes lettres <br>
%m -mois <br>
%A -jour en toutes lettres <br>
%d -jour <br>
%u -numéro du jour dans la semaine (1=Lundi)<br><br>


%H -heure (sur 24 heures) <br>
%I -heure (sur 12 heures) <br>
%M -minute <br>
%S -seconde <br>
%j -numéro du jour dans l'année <br>
%V -numéro de la semaine dans l'année <br>
%% -pourcent<br><br>
