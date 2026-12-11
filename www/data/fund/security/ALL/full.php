Confidentialité, intégrité et disponibilité

Confidentialité, intégrité et disponibilité, appelées ensemble la triade CIA


La confidentialité garantit l’anonymat des données en limitant l’accès par le chiffrement de l’authentification. 
L’intégrité garantit que l’information est exacte et fiable. 
La disponibilité garantit que les personnes autorisées peuvent accéder à l’information.


Confidentialité
Un autre terme pour la confidentialité serait l’anonymat. Les politiques d’entreprise devront limiter l’accès à l’information au personnel autorisé et garantir que seules ces personnes autorisées consultent ces données. Les données peuvent être compartimentées selon le niveau de sécurité ou de sensibilité de l’information. Par exemple, un programme Java ne devrait pas avoir accès aux informations personnelles de tous les employés. Par ailleurs, les employés doivent suivre une formation pour comprendre les bonnes pratiques en matière de protection des informations sensibles pour se protéger et pour protéger l’entreprise contre les attaques. Parmi les méthodes permettant de garantir la confidentialité, il y a le cryptage des données, l’ID et le mot de passe liés au nom d’utilisateur, l'authentification à deux facteurs et la réduction au minimum de l’exposition des informations sensibles.


Intégrité
L’intégrité représente l’exactitude, la cohérence et la fiabilité des données pendant tout leur cycle de vie. Les données ne doivent pas être altérées durant le transfert ni être modifiées par des entités non autorisées. Les permissions de fichiers et le contrôle d’accès pour les utilisateurs peuvent empêcher l’accès non autorisé. Le contrôle des versions peut être utilisé pour empêcher des modifications accidentelles par des utilisateurs autorisés. Les sauvegardes doivent être disponibles pour restaurer les données corrompues et le hachage des sommes de contrôle peut permettre de vérifier l’intégrité des données pendant le transfert.
Une somme de contrôle est utilisée pour vérifier l’intégrité des fichiers ou des chaînes de caractères après leur transfert d’un périphérique à un autre dans votre réseau local ou sur Internet. Les sommes de contrôle sont calculées grâce à des fonctions de hachage. Parmi les sommes de contrôle les plus courantes, il y a MD5, SHA-1, SHA-256 et SHA-512. Une fonction de hash utilise un algorithme mathématique pour transformer les données en une valeur de longueur fixe qui représente les données, comme illustré à la Figure 2. La valeur hachée est simplement présente pour comparaison. Il est impossible d’extraire directement les données d’origine à partir de la valeur hachée. Par exemple, si vous avez oublié votre mot de passe, vous ne pourrez pas le récupérer à partir de la valeur hachée. Il vous faut réinitialiser le mot de passe.
Après le téléchargement d’un fichier, vous pouvez vérifier son intégrité en vérifiant les valeurs hachées à partir de la source en fonction de celles générées en utilisant un calculateur de hachage. En comparant les valeurs de hachage, vous pouvez être sûr que le fichier n’a pas été altéré avec le transfert ou corrompu pendant celui-ci.

Disponibilité
La maintenance des équipements, la réparation des matériels, la mise à jour des systèmes d’exploitation et des logiciels, et la création de sauvegardes permettent de garantir la disponibilité du réseau et des données pour les utilisateurs autorisés. Des plans doivent être mis en place pour reprendre rapidement les activités après des catastrophes naturelles ou d’origine humaine. Des équipements ou des logiciels de sécurité, notamment les pare-feu, évitent les interruptions dues aux attaques comme le déni de service (DoS). Le déni de service survient lorsqu'un hacker tente de saturer les ressources pour que les services ne soient pas disponibles pour les utilisateurs.


Les différents types d’agresseurs

Amateurs – Ces personnes sont quelques fois appelées Script Kiddies. Ce sont généralement des agresseurs avec peu ou pas de compétence. Ils utilisent souvent des outils ou des instructions découverts sur Internet pour lancer des attaques. Certains d’entre eux sont simplement curieux, tandis que d’autres essaient de démontrer leurs compétences et entraînent des méfaits. Ils peuvent utiliser des outils basiques, mais le résultat peut quand même être dévastateur.


Pirates (hackers) – Ce groupe d’agresseurs entre par effraction dans les ordinateurs ou dans les réseaux pour obtenir l’accès. Selon l’objectif de l’intrusion, ces agresseurs sont classés chapeaux blancs, chapeaux gris ou chapeaux noirs. Les agresseurs Chapeaux blancs entrent par effraction dans les réseaux ou dans les systèmes informatiques pour en découvrir les faiblesses afin que la sécurité de ces systèmes puisse être améliorée. Ils effectuent ces intrusions sur autorisation et tous les résultats sont signalés au propriétaire. D’un autre côté, les agresseurs Chapeaux noirs profitent de toute vulnérabilité à des fins personnelles, financières ou politiques illégales. Les agresseurs Chapeaux gris se trouvent entre les Chapeaux noirs et les Chapeaux blancs. Ils peuvent découvrir une vulnérabilité dans un système. Ils peuvent signaler la vulnérabilité aux propriétaires du système si cela correspond à leur plan. Mais certains pirates Chapeaux gris publient les faits sur la vulnérabilité sur Internet pour que d'autres agresseurs puissent l’exploiter.


Pirates organisés – Ces pirates incluent des organisations de cybercriminels, des hacktivistes, des terroristes et des pirates financés par des gouvernements. Les cybercriminels sont généralement des groupes de criminels professionnels qui misent sur le contrôle, le pouvoir et la richesse. Ils sont très sophistiqués et organisés et ils peuvent même offrir des services de cybercrime à d’autres criminels. Les hacktivistes effectuent des déclarations politiques pour sensibiliser sur les questions qui leur sont importantes. Les agresseurs financés par des gouvernements rassemblent des renseignements ou commettent des sabotages au nom de leurs gouvernements. Ces agresseurs sont généralement très bien formés et bien financés et leurs attaques sont axées sur des objectifs spécifiques qui profitent à leur gouvernement.

La figure décrit les pirates Chapeau blanc, Chapeau gris et Chapeau noir. Hackers Chapeau blanc : ce sont des hackers éthiques qui utilisent leurs compétences en programmation à des fins légales, éthiques et louables. Grâce à leur connaissance des systèmes de sécurité informatique, ils essayent de pénétrer des réseaux et de compromettre des systèmes afin d'en détecter les vulnérabilités. Les vulnérabilités de sécurité sont signalées aux développeurs pour qu’ils les corrigent avant qu’elles ne deviennent des menaces. Certaines entreprises attribuent des prix ou des récompenses aux pirates au chapeau blanc lorsqu’ils leur signalent une vulnérabilité. Hackers Chapeau gris : ce sont des personnes qui commettent des délits ou mènent des actions contraires à l'éthique, mais pas à des fins de profit personnel ni pour causer des dommages. Un exemple serait quelqu’un qui met en danger un réseau sans autorisation, puis divulgue la vulnérabilité publiquement. Un hacker au chapeau gris peut divulguer une vulnérabilité à l’entreprise affectée après avoir mis son réseau en danger. Cela permet à l’entreprise de résoudre le problème. Hackers Chapeau noir : ce sont des criminels qui compromettent la sécurité des systèmes informatiques et des réseaux à des fins de profit personnel ou avec des intentions malveillantes, comme attaquer des réseaux. Les hackers en chapeau noir exploitent les vulnérabilités afin de compromettre les systèmes informatiques et les réseaux.

Un exploit est le terme employé pour designer un programme écrit utilisé pour exploiter une vulnérabilité connue.

L’utilisation d’un exploit contre une vulnérabilité est considérée comme une attaque. L’objectif de l’attaque est d’obtenir l’accès à un système, aux données hébergées ou à une ressource spécifique.


En 2015, une vulnérabilité majeure, appelée SYNful Knock, a été découverte dans Cisco IOS. Cette vulnérabilité a permis aux agresseurs d’obtenir le contrôle des routeurs professionnels, notamment les routeurs 1841, 2811 et 3825 de Cisco. Ils pouvaient ainsi espionner toutes les communications réseau et infecter d’autres périphériques réseau. Cette vulnérabilité a été introduite dans le système lors de l’installation d’une version modifiée de l’IOS sur les routeurs. Pour éviter cela, vérifiez constamment l’intégrité de l’image IOS téléchargée et limitez l’accès physique de l’équipement au personnel autorisé.


Projet Zero de Google est un excellent exemple de cette pratique. Après avoir découvert un certain nombre de vulnérabilités sur différents logiciels utilisés par les utilisateurs finaux, Google a constitué une équipe permanente dédiée à la recherche de vulnérabilités des logiciels. Vous pouvez trouver le rapport de recherche sur la sécurité de Google ici. https://code.google.com/p/google-security-research/issues/list?can=1



Vulnérabilités du matériel

Les vulnérabilités sont souvent causées par des défauts de conception du matériel. La mémoire RAM, par exemple, est essentiellement composée de condensateurs installés étroitement les uns près des autres. Il a été découvert qu’à cause de la proximité, les modifications continues appliquées à l’un des condensateurs pouvaient affecter les condensateurs environnants. Sur la base de ce défaut de conception, un exploit appelé Rowhammer a été créé. En réécrivant à plusieurs reprises la mémoire dans les mêmes adresses, l’exploit de Rowhammer permet de récupérer des données à partir des cellules de mémoire d’une adresse à proximité, même si les cellules sont protégées.