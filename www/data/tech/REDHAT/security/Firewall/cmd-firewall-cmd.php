<h3>firewall-cmd Command</h3>

<h4>Options</h4>

--get-default-zone<br>
--set-default-zone <i>zone-name</i><br>
--get-active-zones<br>
--new-zone=zone-name<br>
--get-zones<br>

<font color="blue">--get-services</font> List of All Available Services<br>

--runtime-to-permanent<br>
--permanent<br>
--panic-on<br>
--panic-off<br>
--query-panic <br>
--list-ports<br>

--remove-port=port-number/port-type

<hr>

<?php
echo "<pre>" . htmlspecialchars(file_get_contents($dbrh."security/firewall/cmd-firewall-cmd.dav")) . "</pre>";
?>