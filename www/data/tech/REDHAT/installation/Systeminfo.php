<h4>System Information</h4>

La commande lsb_release est fournie par le package redhat-lsb-core sur RHEL/CentOS 8.
<?php
//echo "<pre>" . htmlspecialchars(file_get_contents($dbrh."installation/lsb_release.dav")) . "</pre>";
?>


<pre>
<fieldset ID="cli-1">

[root@redhat yum.repos.d]# lsb_release -a
LSB Version:    :core-4.1-amd64:core-4.1-noarch
Distributor ID: RedHatEnterprise
Description:    Red Hat Enterprise Linux release 8.1 (Ootpa)
Release:        8.1
Codename:       Ootpa



[root@redhat yum.repos.d]# cat /etc/os-release
NAME="Red Hat Enterprise Linux"
VERSION="8.1 (Ootpa)"
ID="rhel"
ID_LIKE="fedora"
VERSION_ID="8.1"
PLATFORM_ID="platform:el8"
PRETTY_NAME="Red Hat Enterprise Linux 8.1 (Ootpa)"
ANSI_COLOR="0;31"
CPE_NAME="cpe:/o:redhat:enterprise_linux:8.1:GA"
HOME_URL="https://www.redhat.com/"
BUG_REPORT_URL="https://bugzilla.redhat.com/"

REDHAT_BUGZILLA_PRODUCT="Red Hat Enterprise Linux 8"
REDHAT_BUGZILLA_PRODUCT_VERSION=8.1
REDHAT_SUPPORT_PRODUCT="Red Hat Enterprise Linux"
REDHAT_SUPPORT_PRODUCT_VERSION="8.1"


[root@redhat yum.repos.d]# cat /etc/redhat-release
Red Hat Enterprise Linux release 8.1 (Ootpa)
</fieldset>
</pre>