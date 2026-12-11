<h3>Deployment Script</h3>

<font color="green">
<ol>
<li>Identifiez les étapes du déploiement
<li>Transposez les étapes en rôles Ansible
</ol></font>


<h4>Rôle</h4>

<p>Un rôle est une structure arborescente constituée de répertoires et de fichiers de configuration YAML, qui vont avoir pour fonction d’installer tel ou tel système. Les rôles peuvent être imbriqués et interdépendants les uns des autres.</p>

Un rôle est donc un ensemble de fichiers organisés dans une structure arborescente.

<p>Le but des rôles est de pouvoir agglomérer des opérations cohérentes (dans les fichiers YAML), afin de pouvoir les réutiliser de façon modulaire. Vous pouvez voir un rôle comme un ensemble d’opérations qui ont un rôle commun, comme par exemple le rôle d’installer Apache, ou le rôle de configurer MariaDB. </p>

<p>Les répertoires sont tous optionnels, excepté le répertoire <font color="blue">tasks</font> qui doit contenir le fichier <font color="blue">main.yml</font>. Ansible va traiter en premier ce fichier à l’appel d’un rôle.</p>


<h4>Tâche</h4>

<p>Une tâche est une instruction décrite en YAML dans un fichier de configuration. Chaque tâche utilise un module ainsi que quelques éventuels arguments supplémentaires.</p>

De façon schématique, vous pouvez retenir que :<br><br>

- un rôle contient un ou plusieurs fichiers de configuration (YAML) ;<br>
- un fichier de configuration contient une ou plusieurs tâches ;<br>
- une tâche fait appel à un module. <br><br>

Le YAML (Yet Another Markup Language). YAML permet d’écrire des structures de données qui peuvent être spécifiées sous la forme de listes.