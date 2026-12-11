<h3>Zabbix Agent</h3>
Zabbix agents on monitored devices<br><br>

Service : zabbix-agent<br><br>

Configuration file : <font color="red">/etc/zabbix/zabbix_agentd.conf</font><br><br>

Default Port : 10050<br><br>

<h4>Active Check</h4>

Usually Zabbix Server monitors agents on port 10050 to get data. Active Check feature permit Agent to automatically send data to Server on 10051 port.<br><br>

<b>Configuration</b><br><br>

<i>ServerActive=server_ip</i><br><br>

this IP must be the first IP on the setting "Server" line.<br><br>