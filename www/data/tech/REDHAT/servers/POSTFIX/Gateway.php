I will show you on how to setup a mail forwarding run in Postfix, which is my MX record will be the email gateway and this server will forward all emails to my mail server which run under cPanel.

What we really need is an MTA (mail transfer agent), application which route your email here and there until all the transaction complete and the email reach the destination.

1. In this case, I already have MX record which pointing to my cPanel server for 3 domains as below:

getmail.com.    MX    10    mail.getmail.com.
mail             A          28.90.166.173
 
yoursetup.net.    MX    10    mail.yoursetup.net.
mail               A          28.90.166.173
 
mymouse.biz.    MX    10    mail.mymouse.biz.
mail             A          28.90.166.173

5. Add following line at the end of line of this file. We tell Postfix to forward the email based on map that we will create in /etc/postfix/transport:

transport_maps = hash:/etc/postfix/transport

6. Lets create the mail route map. Edit /etc/postfix/transport using text editor and add following line:

getmail.com smtp:[28.90.166.73]
yoursetup.net smtp:[28.90.166.73]
mymouse.biz smtp:[28.90.166.73]

7. Any changes to this file will required us to run following command so Postfix will update the mail route:

postmap /etc/postfix/transport
