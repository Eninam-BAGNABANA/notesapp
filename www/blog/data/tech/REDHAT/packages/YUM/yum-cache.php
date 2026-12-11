<h3>Yum Cache</h3>
By default, yum deletes downloaded data files when they are no longer needed after a successful operation. However, you can enable
caching, so that the package files downloaded by yum stay in cache directories.<br>
Yum stores temporary files in the <font color="blue">/var/cache/yum/$basearch/$releasever/</font> directory<br>
You can find the values for the $basearch and $releasever variables in the output of the yum version command<br><br>
 
To change the default cache location, modify the cachedir option in the [main] section of the   <font color="blue">/etc/yum.conf</font> configuration file.<br><br>
 
To retain the cache of packages after a successful installation, add the following text to the [main] section of <font color="blue">/etc/yum.conf</font>.
<font color="green">keepcache = 1</font><br>


To download and install repositories from the Red Hat Network (RHN), a current subscription is required<br><br>