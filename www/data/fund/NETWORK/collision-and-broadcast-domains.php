<h3>Collision and Broadcast Domains</h3>

Un domaine de collision est un reseau de machines dans lequel lorsque 2 hotes envoient simultanement des paquets on a risque de collision dans tout le reseau

Un domaine de diffusion


Hub<br>
■ Lui et l'ensemble des equipements qui lui sont connectes constituent un domaine de collision<br>
■ Lui et l'ensemble des equipements qui lui sont connectés constituent un domaine de diffusion<br><br>


Bridge<br>
■ Chaque interface constitue un domaine de collision<br>
■ Lui et l'ensemble des equipements qui lui sont connectés constituent un domaine de diffusion<br><br>


Switch<br>
■ Chaque interface constitue un domaine de collision<br>
■ Lui et l'ensemble des equipements qui lui sont connectés constituent un domaine de diffusion<br><br>


Router<br>
■ Chaque interface constitue un domaine de collision<br>
■ Chaque interface constitue un domaine de diffusion<br><br>


<table cols=1>
<tr><td>Device</td><td>Collision Domains</td><td>Broadcast Domain</td><td></td><td></td><tr>
<tr><td>Hub</td>   <td>1</td><td>1</td><td></td><td></td><tr>
<tr><td>Bridge</td><td>n</td><td>1</td><td></td><td></td><tr>
<tr><td>Switch</td><td>n</td><td>1</td><td></td><td></td><tr>
<tr><td>Router</td><td>n</td><td>n</td><td></td><td></td><tr>
</table>