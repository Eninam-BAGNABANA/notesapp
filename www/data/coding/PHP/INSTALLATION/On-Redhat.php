
Configuration des dépôts necessaires pour l installation des ressources

Il faut configurer 2 dépôts : EPEL et REMI

Les commandes ci-dessous permettent de configurer ces dépôts sur notre système

sudo yum -y install https://dl.fedoraproject.org/pub/epel/epel-release-latest-8.noarch.rpm
sudo yum -y install https://rpms.remirepo.net/enterprise/remi-release-8.rpm



dnf -y install dnf-utils
dnf install https://rpms.remirepo.net/enterprise/remi-release-8.rpm -y

dnf install php php-cli php-common




--------------------------------
php --modules : php command to show modules