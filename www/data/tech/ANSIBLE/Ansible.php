<text ID="cmd"># yum install ansible</text><br><br>


Inventory<br><br>



Playbooks<br><br>



Execution
ansible-playbook -i inventory.ini playbook.yml -u ubuntu

-u remote_ssh_user



<hr>

PRESENTATION
15
ANSIBLE - BAGNABANA Eninam

Un
node manager, ou control node est un poste qui
contrôle les nodes grâce à sa connexion SSH Il dispose d'une
version Ansible d’installé pour leur pousser les tâches
d’automatisation grâce aux commandes ansible et ansible
playbook Ça peut être n’importe quelle machine Linux,
mais pas Windows

Qu'est-ce qu'Ansible ?
Ansible est un moteur d'automatisation informatique open source, qui peut éliminer la corvée de votre vie professionnelle et améliorer également considérablement l'évolutivité, la cohérence et la fiabilité de votre environnement informatique.


Vous pouvez utiliser Ansible pour automatiser trois types de tâches :
■ Provisioning 
■ Gestion de la configuration 
■ Déploiement d'applications


Provisioning : configurez les différents serveurs dont vous avez besoin dans votre infrastructure.

Gestion de la configuration : modifiez la configuration d'une application, d'un système d'exploitation ou d'un appareil ; démarrer et arrêter les services ; installer ou mettre à jour des applications ; mettre en place une politique de sécurité ; ou effectuer une grande variété d'autres tâches de configuration.


