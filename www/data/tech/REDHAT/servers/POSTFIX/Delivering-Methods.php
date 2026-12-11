Delivering methods
	Local delivery
	To another server via DNS server with MX records
	To another server by routing
	Relay to another server to deliver it for you


To another server by routing
	Edit /etc/postfix/main.cf
transport_maps = hash:/etc/postfix/transport

	Edit /etc/postfix/transport
domain1.tld smtp :[IP or name]
domain2.tld smtp :[ IP or name]

NB : add these domains to $mydestination setting in /etc/postfix/main.cf
[ ] are used to avoid MX record search

	#postmap /etc/postfix/transport

