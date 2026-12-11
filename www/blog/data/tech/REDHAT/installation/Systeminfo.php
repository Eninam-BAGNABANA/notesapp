<h4>System Information</h4>

La commande lsb_release est fournie par le package redhat-lsb-core sur RHEL/CentOS 8.
<?php
echo "<pre>" . htmlspecialchars(file_get_contents($dbrh."installation/lsb_release.dav")) . "</pre>";
?>