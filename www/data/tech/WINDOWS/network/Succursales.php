<h3>Succursales</h3>

<p>Les succursales peuvent présenter des défis pour les administrateurs réseau. Lorsque les organisations ont des infrastructures centralisées, comme les serveurs de base de données dans un centre de données ou les serveurs de fichiers situés au siège, l’accès à partir de succursales est souvent limité en raison de la bande passante réduite des connexions de réseau étendu (WAN). </p>


Il existe plusieurs façons différentes d’utiliser Windows Server 2016 pour passer outre les limites de tels scénarios de succursales. 


<h4>Scénarios pour les succursales</h4> 

Fournir un niveau adéquat de ressources en informatique aux utilisateurs des succursales peut 
être une tâche difficile. Les scénarios les plus courants sont 

<font color="green">
<ul>
<li>Connexions WAN peu fiables ou lentes
<li>Bureaux avec un petit nombre d’utilisateurs 
<li>Manque de personnel informatique (IT)
<li>Manque de sécurité physique ou de stockage d'infrastructure sécurisé
<li>Dépendance vis-à-vis des infrastructures qui se trouvent au siège. 
</ul></font>


<b>Connexions WAN peu fiables ou lentes</b><br>
<p>L’emplacement de votre succursale peut avoir une connexion WAN au centre de données ou au siège social, où les infrastructures et les services centralisés sont hébergés. Si l’emplacement de la succursale dépend de la connectivité aux services centralisés, une connexion réseau peu fiable ou lente peut être frustrante pour les utilisateurs et il est difficile de fournir des services qui nécessitent une connectivité constante ou une bande passante élevée. Les entreprises qui n’ont pas de connexions WAN dédiées et qui utilisent une connexion par réseau privé virtuel (VPN) de site à site peuvent aussi avoir des problèmes de fiabilité et de bande passante. </p>

<b>Bureaux avec un petit nombre d’utilisateurs</b><br>
<p>Certaines succursales peuvent n’avoir que quelques utilisateurs, parfois moins de cinq. Il est souvent difficile de justifier la mise en place de ressources d’infrastructure dans des bureaux avec si peu d’utilisateurs. Si une succursale ne dispose pas d’infrastructure de serveur sur site, il peut être difficile de fournir aux utilisateurs de la succursale les mêmes fonctionnalités que celles fournies aux utilisateurs dans des endroits disposant des ressources de serveur. Les petites succursales avec des connexions WAN lentes sont confrontées à d’autres problèmes, étant donné que toutes les communications avec des serveurs centralisés, tels que des contrôleurs de domaine AD DS, des serveurs DNS, des serveurs de fichiers ou des serveurs d’applications, doivent être transmises par la liaison WAN. </p>

<b>Manque de personnel informatique (IT)</b><br>
<p>Lorsqu’une succursale ne dispose pas de personnel informatique, il peut être difficile d’assurer une gestion adéquate pour les infrastructures locales. Les tâches administratives courantes telles que les sauvegardes du serveur, l’entretien de routine, les mises à niveau et le dépannage doivent être effectuées soit par les utilisateurs locaux, qui pourraient manquer de formation et d’expertise, soit par le personnel informatique à distance, qui pourraient trouver les tâches administratives difficiles ou impossibles à effectuer depuis leur emplacement hors site</p>

<b>Manque de sécurité physique ou de stockage d'infrastructure sécurisé</b><br>
<p>Les emplacements de vos succursales pourraient ne pas disposer d’emplacements sécurisés pour abriter l’infrastructure de serveur dont disposent la plupart des sièges et centres de données. Si vous ne pouvez pas sécuriser physiquement un serveur, comme dans une armoire de serveur verrouillée, le serveur est susceptible d’être volé ou endommagé, ou de subir des influences environnementales comme celles de la chaleur et de l’humidité. Les serveurs qui contiennent des informations organisationnelles importantes ne peuvent pas être conservés dans de telles conditions. L’absence de cette infrastructure peut avoir un impact négatif sur la productivité des utilisateurs de la succursale. </p>

<b>Dépendance vis-à-vis des infrastructures qui se trouvent au siège.</b><br>
<p>Quand une succursale doit accéder à des ressources situées dans un centre de données ou au siège social, la connectivité WAN devient extrêmement importante pour le bon fonctionnement de cette succursale. Si la connexion WAN est indisponible, la succursale ne peut pas fonctionner. De même, si les fichiers ou les applications hébergés sur un serveur deviennent indisponibles pour cause de défaillance ou de maintenance du serveur, la productivité de la succursale en est affectée. </p>



