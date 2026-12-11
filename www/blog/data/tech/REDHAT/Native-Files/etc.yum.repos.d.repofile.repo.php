<h3>/etc/yum.repos.d/<i>name</i>.repo</h3>

<font color="blue">[<i>repo-ID</i>]</font><br>
<font color="blue">name=<i>name</i></font><br>
<font color="blue">metadata_expire=-1</font><br>
<font color="blue">baseurl=<i>url</i></font><br>
<font color="blue">baseurl=ftp://<i>ftpserver/repodirectory</i></font> for repositories accessible via ftp server <br>
<font color="blue">baseurl=file://<i>repodirectory</i></font> for local repository <br>
<font color="blue">enabled=0</font> (inactive repository) <br>
<font color="blue">enabled=1</font>(active repository)<br>
<font color="blue">gpgcheck=1</font> (secured transfer) <br>
<font color="blue">gpgcheck=0</font> (unsecured transfer)<br>
<font color="blue">gpgkey=file:///etc/pki/rpm-gpg/RPM-GPG-KEY-redhat-release</font> # Secure transfer Key file<br>
