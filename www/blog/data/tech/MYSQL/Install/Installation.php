

Check your OS version and MySQL Community versions
<a target="_blank" href="https://dev.mysql.com/downloads/mysql/" >https://dev.mysql.com/downloads/mysql/</a><br>


<pre>
Check Password
grep 'temporary password' /var/log/mysqld.log   find temporary root password   Nc%Qa;dYY9rW   


mysql -uroot -p

ALTER USER 'root'@'localhost' IDENTIFIED BY 'P@ss2023Shawid';
flush privileges;
exit; 


mysql> ALTER USER 'root'@'localhost' IDENTIFIED BY 'P@ss2023Shawid';
Query OK, 0 rows affected (0.01 sec)

mysql> show databases;
+--------------------+
| Database           |
+--------------------+
| information_schema |
| mysql              |
| performance_schema |
| sys                |
+--------------------+
4 rows in set (0.01 sec)





wget https://dev.mysql.com/get/Downloads/MySQL-8.4/mysql-community-server-8.4.4-1.el8.x86_64.rpm
MD5: a10acdaafe00dfe01704e5bcf0a764b8


[root@redhat yum.repos.d]# yum install https://dev.mysql.com/get/Downloads/MySQL-8.4/mysql-community-server-8.4.4-1.el8.x86_64.rpm


sudo dnf install https://dev.mysql.com/get/mysql80-community-release-el8-1.noarch.rpm

</pre>


<h4>Install MySQL on Centos/RHEL version 7 or RPM Packages OS</h4>

<ol>
<li>- <font color="blue">[root@redhat ~]# yum update </font>
<li>- <font color="blue">[root@redhat ~]# curl -sSLO https://dev.mysql.com/get/mysql80-community-release-el7-7.noarch.rpm </font>
<li>- <font color="blue">[root@redhat ~]# md5sum mysql80-community-release-el7-7.noarch.rpm </font>    command to ensure that the MySQL repository packages
<li>- <font color="blue">[root@redhat ~]# rpm -ivh mysql80-community-release-el7-7.noarch.rpm </font>  Adding MySQL repository
<li>- <font color="blue">[root@redhat ~]# yum repolist </font>              Verify
<li>- <font color="blue">[root@redhat ~]# yum install mysql-server </font>
<li>- <font color="blue">[root@redhat ~]# systemctl start mysqld </font>
<li>- <font color="blue">[root@redhat ~]# systemctl enable mysqld </font>
<li>- <font color="blue">[root@redhat ~]# systemctl status mysqld </font>
<li>- <font color="blue">[root@redhat ~]# firewall-cmd --add-port=3306/tcp --permanent </font>
<li>- <font color="blue">[root@redhat ~]# grep 'temporary password' /var/log/mysqld.log  </font>  find temporary root password   Nc%Qa;dYY9rW  
</ol>