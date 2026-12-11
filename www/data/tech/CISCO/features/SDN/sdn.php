<h3>Software Defined Networking (SDN)</h3>


<p>Si vous avez travaillé sur des installations Wi-Fi d'entreprise au cours de la dernière décennie, vous auriez conçu votre réseau physique, puis configuré un type de contrôleur réseau gérant tous les points d'accès sans fil du réseau. On peut faire de même pour les routeurs et les switchs, et c'est précisément cette gestion centralisée des trames et des paquets réseau que SDN (Software Defined Networking) nous fournit.</p>

<p>SDN (Software Defined Networking) supprime l'intelligence des périphériques réseau en ayant un contrôleur central qui gère le réseau au lieu d'avoir un système d'exploitation complet (Cisco IOS) sur chaque périphérique. À son tour, le contrôleur gère le réseau en automatisant la configuration et les corrections sur tous les périphériques. Ainsi, à la place des périphériques réseau disposant chacun de plans de contrôle individuels, nous disposons désormais d'un plan de contrôle centralisé qui consolide toutes les opérations réseau dans le contrôleur SDN.</p>


APPLICATION PROGRAMMING INTERFACES (APIs)<br><br>
<p>APIs permet aux applications de contrôler et de configurer le réseau sans intervention humaine. Les API sont un autre type d'interface de configuration, tout comme les interfaces CLI, SNMP ou GUI, qui facilitent les opérations entre machines.</p>

The SDN architecture slightly differs from the architecture of traditional networks by adding a third layer, the application plane, as described her <br><br>

<img src="/DATA/NETWORK/cisco/features/SDN/sdn-architecture.png"><br><br>

<font color="blue">■ Data (or forwarding) plane</font> Contient des éléments de réseau, c'est-à-dire tout périphérique physique ou virtuel traitant du trafic de données.<br><br>

<font color="blue">■ Control plane</font> c´est généralement une solution logicielle, les contrôleurs SDN résident ici pour assurer un contrôle centralisé des routeurs et des Switch qui peuplent le data plane, en supprimant le control plane de chaque périphérique.<br><br>

<font color="blue">■ Application plane</font> cette nouvelle couche contient les applications qui communiquent leurs exigences réseau vers le contrôleur à l'aide d'API.<br><br>






<b>Cisco APIC-EM</b><br><br>
Cisco Application Policy Infrastructure Controller Enterprise Module (APIC-EM) est un contrôleur Cisco SDN, qui utilise les API précédemment mentionnées pour la gestion des politiques et la sécurité via un seul contrôleur, en faisant abstraction du réseau et en simplifiant les services.<br><br>

APIC-EM fournit une automatisation centralisée des profils d'application basés sur des règles, et l'interface APIC-EM Northbound est la seule API dont vous aurez besoin pour contrôler votre réseau.<br><br>

APIC-EM est plutôt cool, facile à utiliser, et automatise les tâches que les ingénieurs réseau font depuis plus de 20 ans. À première vue, cela semble remplacer nos emplois actuels et, dans certains cas, les personnes qui résistent au changement seront certainement remplacées. <br><br>

Figure  demonstrates exactly where the APCI-EM controller sits in the SDN stack.<br>
<img src="/DATA/NETWORK/cisco/features/SDN/sdn-pic3.png"><br><br>
