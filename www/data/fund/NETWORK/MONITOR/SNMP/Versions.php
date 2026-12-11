<h3>SNMP Versions</h3>

<p><font color="blue">SNMPv1</font> Supports plaintext authentication with community strings and uses only UDP.</p>

<p><font color="blue">SNMPv2c</font> Supports plaintext authentication with community strings with no encryption but provides GET BULK, which is a way to gather many types of information at once and minimize the number of GET requests. It offers a more detailed error message reporting method called INFORM, but it’s not more secure than v1. It uses UDP even though it can be configured to use TCP.</p>

<p><font color="blue">SNMPv3</font> Supports strong authentication with MD5 or SHA, providing confidentiality (encryption) and data integrity of messages via DES or DES-256 encryption between agents and managers. GET BULK is a supported feature of SNMPv3, and this version also uses TCP.</p>


