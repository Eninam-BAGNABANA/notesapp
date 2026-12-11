<h3>The message types with SNMP</h3>

<p>The manager as well as the agents are able to exchange messages with each
other by means of various functions, or to issue queries as needed.</p>


In SNMP, the essential basic functions (also referred to as protocol data unit (PDU) type) are as follows:<br><br>

•<font color="blue"> GET (SNMPv1,2):</font>
Reads the value (content) of an SNMP object whose complete identification number (OID) is known (individual variables such as date or time).<br><br>

•<font color="blue"> GETNEXT (SNMPv1,2):</font>
Reads the value (content) of the SNMP object that logically follows the object referenced by the given identification number (OID) within the MIB
implemented in the agent.<br><br>

•<font color="blue"> GETBULK (SNMPv2):</font>
Expansion of the GETNEXT function that makes it possible to issue only one request in order to obtain an entire sequence of objects as a response.<br><br>

•<font color="blue"> SET (SNMPv1,2):</font>
Writes the value (content) of an SNMP object whose complete identification number (OID) is known (e.g. individual variables such as date or time).<br><br>

•<font color="blue"> INFORM (SNMPv2):</font>
When a specific event occurs, an SNMP informer sends a message to one or more management systems. INFORM messages must be acknowledged by the manager.<br><br>

•<font color="blue"> TRAP (SNMPv1,2):</font> 
This message type enables agents to asynchronously report events to a manager. The manager does not issue an acknowledgment.<br><br>
