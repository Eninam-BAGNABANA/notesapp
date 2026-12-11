$ telnet mail.example.com 25
Trying 10.232.45.151
Connected to localhost.
Escape character is '^]'.
the server greets you with its banner:
220 mail.example.com ESMTP Postfix
After receiving the welcome banner, introduce yourself with the HELO command. The hostname
after the HELO command should be the name of the system you're connecting from:
HELO mail.oreilly.com
The server replies with a success. So you may continue:
250 mail.oreilly.com
Indicate who the message is from with the MAIL FROM command:
MAIL FROM:<info@oreilly.com>
The server accepts the sending address:
250 Ok
Indicate who the message is to with the RCPT TO command:
RCPT TO:<kdent@example.com>
The server accepts the recipient address:
250 Ok
Now you are ready to send the content of the message. The DATA command tells the server that you have an RFC 2822 message ready to transfer:
DATA
The server replies that it accepts the command and is expecting you to begin sending data:
354 End data with <CR><LF>.<CR><LF>
At this point, you can transfer the entire contents of your message. The contents of messages start with the message headers. When the message itself is finished, indicate the end by sending a single period on a line by itself.
The server acknowledges the end of your message and replies that the transfer was
successfully completed:
250 Ok: queued as 5FA26B3DFE
At this point the server has taken responsibility for the message. If you wanted to continue with more commands, you could do so now. Since you have no other messages to deliver to this server, you can start to disconnect with the quit command:
quit
The server replies with a success and disconnects:
221 Bye
Finally, the Telnet client tells you that the connection has ended returns to the command
prompt:
Connection closed by foreign host.

