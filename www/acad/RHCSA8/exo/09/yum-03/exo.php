<h3>Exercise: Working with Modules</h3>

<ol>
<li>Type <font color="blue">yum module list. </font> You’ll see a list of all modules that are available.<br><br>
<li>Type <font color="blue">yum module provides httpd. </font> This will show you that the httpd package is a part of the httpd module. As this module has just one stream, we’ll have a look at the PHP module in the next steps in this exercise.<br><br>
<li>Type <font color="blue">yum module info php</font> to get information about the php module. This gives information about the default PHP application stream.<br><br>
<li>To investigate packages in the application stream for PHP 7.1, type <font color="blue">yum module info --profile 7.1. </font><br><br>
<li>Type <font color="blue">yum module install php:7.1/devel. </font>This will install PHP from the PHP 7.1 application stream, using the developer profile. Notice that by installing it from this specific stream, you’ll also enable the 7.1 application stream.<br><br>
<li>Type <font color="blue">yum module install php:7.2</font> to switch to the newer version of the PHP module.<br><br>
<li>To ensure that all dependent packages are updated as well, type <font color="blue">yum distro-sync. </font>
</ol>