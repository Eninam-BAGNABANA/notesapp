<h3>Configuration des étendues globales et des étendues de multidiffusion</h3>


<h4>Configuration d’une étendue globale DHCP</h4>

<p>Une étendue globale est une fonctionnalité administrative des serveurs DHCP (Dynamic Host Configuration Protocol) qui exécutent Windows Server 2008. Vous pouvez la créer et la gérer à l’aide du composant logiciel enfichable MMC (Microsoft Management Console) DHCP. À l’aide d’une étendue globale, vous pouvez regrouper plusieurs étendues sous la forme d’une seule entité administrative. Cette fonctionnalité permet à un serveur DHCP de prendre en charge :</p>

<p>les clients DHCP situés sur un seul segment réseau physique (tel qu’un segment de réseau local Ethernet) lorsque plusieurs réseaux IP logiques sont utilisés (lorsque plusieurs réseaux IP logiques sont utilisés sur chaque sous-réseau ou réseau physique, de telles configurations sont souvent appelées des multiréseaux) ;</p>

<p>les clients DHCP distants situés à l’extrémité des agents de relais DHCP et BOOTP (lorsque le réseau situé à l’extrémité de l’agent de relais utilise des multiréseaux).</p>

<p>Dans les configurations de multiréseaux, vous pouvez utiliser des étendues globales DHCP pour regrouper et activer des plages d’étendues individuelles d’adresses IP utilisées sur votre réseau. Ainsi, le serveur DHCP peut activer et fournir des baux à partir de plusieurs étendues aux clients situés sur un seul réseau physique.</p>

<p>Les étendues globales peuvent résoudre des types de problèmes de déploiement DHCP spécifiques pour les multiréseaux, notamment pour ce qui est des situations suivantes :</p>

<p>Le pool d’adresses disponibles pour une étendue actuellement active est presque vide et d’autres ordinateurs doivent être ajoutés au réseau. L’étendue d’origine inclut la plage adressable complète pour un réseau IP unique d’une classe d’adresses spécifiée. Vous devez utiliser une autre plage d’adresses IP pour étendre l’espace d’adressage du même segment réseau physique.</p>

<p>Les clients doivent migrer au fil du temps vers une nouvelle étendue (par exemple pour renuméroter le réseau IP actuel à partir d’une plage d’adresses utilisée dans une étendue active existante vers une nouvelle étendue qui contient une autre plage d’adresses IP).</p>

<p>Vous souhaitez utiliser deux serveurs DHCP sur le même segment réseau physique pour gérer des réseaux IP logiques distincts.</p>

Pour créer une étendue globale


<font color="green">
<ol>
<li>Ouvrez le composant logiciel enfichable DHCP.<br><br>

<li>Dans l’arborescence de la console, cliquez sur le serveur DHCP à configurer.<br><br>

<li>Dans le menu Action, cliquez sur Nouvelle étendue globale.
Cette option de menu apparaît uniquement s’il existe au moins une étendue créée au niveau du serveur DHCP qui n’appartient actuellement à aucune étendue globale.<br><br>

<li>Suivez les instructions qui s’affichent dans l’Assistant Nouvelle étendue globale.
</ol></font>



<h4>Configuration d’une étendue de multidiffusion DHCP</h4>

<p>La multidiffusion est l’envoi de trafic réseau à un groupe d’hôtes de destination de points de terminaison. Seuls les membres du groupe d’hôtes de points de terminaison qui écoutent le trafic de multidiffusion (le groupe de multidiffusion) traitent ce trafic de multidiffusion. Tous les autres hôtes de nœuds ignorent le trafic de multidiffusion.</p>

<p>Les étendues de multidiffusion sont prises en charge à l’aide du protocole MADCAP (Multicast Address Dynamic Client Allocation Protocol), lequel permet d’effectuer l’allocation des adresses de multidiffusion. Le protocole MADCAP décrit la manière dont l’allocation des adresses de multidiffusion ou les serveurs MADCAP peuvent fournir de manière dynamique des adresses IP à d’autres ordinateurs (clients MADCAP) sur votre réseau.</p>

<p>En règle générale, un serveur MADCAP est également un serveur de multidiffusion (MCS) utilisé pour prendre en charge la multidiffusion IP. Un serveur MCS gère l’utilisation partagée ou collective de l’adresse IP de multidiffusion allouée et diffuse le trafic de données aux membres qui partagent l’utilisation de l’adresse de groupe spécifiée.</p>

<p>Une fois qu’un serveur MCS est configuré et qu’il a reçu une adresse de groupe à utiliser, tous les clients de multidiffusion qui ont inscrit leur appartenance auprès du serveur MCS peuvent recevoir les flux envoyés à cette adresse. L’inscription auprès du serveur MCS permet aux clients de participer efficacement au processus de flux, notamment dans le cadre des transmissions vidéo en temps réel et des transmissions réseau audio. Le serveur MCS gère également la liste des groupes de multidiffusion, en mettant à jour son appartenance et son état afin que le trafic de multidiffusion soit reçu par tous les membres actuels.</p>

Cette procédure permet de créer une étendue de multidiffusion.<br><br>

Pour effectuer cette procédure, vous devez appartenir au minimum au groupe Administrateurs ou Administrateurs DHCP.<br><br>



Pour créer une étendue de multidiffusion<br><br>

<font color="green">
<ol>
<li>Ouvrez le composant logiciel enfichable MMC (Microsoft Management Console) DHCP.

<li>Dans l’arborescence de la console, cliquez sur le serveur DHCP à configurer.

<li>Dans le menu Action, cliquez sur Nouvelle étendue de multidiffusion.

<li>Suivez les instructions qui s’affichent dans l’Assistant Nouvelle étendue de multidiffusion.
</ol></font>