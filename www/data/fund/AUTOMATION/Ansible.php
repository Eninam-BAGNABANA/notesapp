<h3>Ansible</h3>

<h4>Introduction</h4>

<p>Son créateur s’appelle Michael DeHaan ; la première version de Ansible date de 2012. Depuis, Ansible s'enrichit constamment et une version majeure est proposée approximativement tous les deux mois. </p>

<p>Le nom Ansible est tiré d’un roman de science-fiction écrit par Ursula Le Guin, et qui désigne un moyen de communication plus rapide que la lumière.</p>

Entretemps, Ansible a été racheté en 2015 par Red Hat ; la communauté compte plus de 3 500 contributeurs.  

Red Hat a été racheté par IBM en 2018. Donc, Ansible appartient désormais à IBM. 


<h4>What is Ansible?</h4>

<p>Ansible is an open-source IT automation engine, which can remove
drudgery from your work life, and will also dramatically improve the scalability,
consistency, and reliability of your IT environment.</p>

We’ll start to explore how to automate repetitive system administration tasks using Ansible,


What is Ansible and what can it automate?

You can use Ansible to automate three types of tasks:<br><br>

<p>■ <font color="blue">Provisioning</font>: Set up the various servers you need in your infrastructure.</p>

<p>■ <font color="blue">Configuration management</font>: Change the configuration of an application, OS, or
device; start and stop services; install or update applications; implement a security
policy; or perform a wide variety of other configuration tasks.</p>

<p>■ <font color="blue">Application deployment</font>: Make DevOps easier by automating the
deployment of internally developed applications to your production systems.</p>


<p>Ansible can automate IT environments whether they are hosted on traditional bare
metal servers, virtualization platforms, or in the cloud. It can also automate the
configuration of a wide range of systems and devices such as databases, storage
devices, networks, firewalls, and many others.</p>


<p>The best part is that you don’t even need to know the commands used to accomplish a
particular task. You just need to specify what state you want the system to be in
and Ansible will take care of it.</p>

For example, to ensure that your web servers are running
the latest version of Apache, you could use a playbook similar to the following and Ansible
would handle the details.
---
- hosts: webservers
vars:
http_port: 80
max_clients: 200
remote_user: root
tasks:
- name: ensure apache is at the latest version
yum: name=httpd state=latest
- name: write the apache config file
template: src=/srv/httpd.j2 dest=/etc/httpd.conf

notify:
- restart apache
- name: ensure apache is running (and enable it at boot)
service: name=httpd state=started enabled=yes
handlers:
- name: restart apache
service: name=httpd state=restarted

<p>The line in the above playbook that actually installs or updates Apache is “yum:
name=httpd state=latest”. You just specify the name of the software package (httpd)
and the desired state (latest) and Ansible does the rest. The other tasks in the playbook
update the Apache config file, restart Apache, and enablea Apache to run at boot time.</p>


<h4>Why Ansible?</h4>
<p>There are many other IT automation tools available, including more mature ones like
Puppet and Chef, so why would you choose Ansible? The main reason is simplicity.
<font color="red">Michael DeHaan</font>, the creator of Ansible, already had a lot of experience with other
configuration management tools when he decided to develop a new one. He said that he
wanted “a tool that you could not use for six months, come back to, and still remember.”</p>

<p>DeHaan accomplished this by using YAML, a simple configuration language.
Puppet and Chef, on the other hand, use Ruby, which is more difficult to learn. This
makes Ansible especially appealing to system administrators.</p>

<p>DeHaan also simplified Ansible deployment by making it agentless. That is, instead of
having to install an agent on every system you want to manage (as you have to do with
Puppet and Chef), Ansible just requires that systems have Python (on Linux servers)
or PowerShell (on Windows servers) and SSH.</p>

<h4>What is Ansible? A New Learning Path</h4>
Although Ansible is easier to learn than many of the other IT automation engines, you still
need to learn a lot before you can start using it.

Whether you need to make your life easier by automating your administration tasks or
you’re interested in becoming a DevOps professional, Ansible is a good place to start.