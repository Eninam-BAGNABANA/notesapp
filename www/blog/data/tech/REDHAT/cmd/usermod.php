<h3>usermod Command</h3>

<h4>Syntax</h4>
<font color="blue">[root@lab ~]# usermod <i>Options</i> <i>username</i></font>

<h4>Options</h4>
<font color="blue">-c "<i>COMMENT</i>"</font> = We can add comment field for the useraccount<br>
<font color="blue">--expiredate=<i>YYYY</i>-<i>MM</i>-<i>DD</i></font> or  <font color="blue">-e=<i>YYYY</i>-<i>MM</i>-<i>DD</i></font> 
Using this option we can make the account expiry in specific period. 
Example --expiredate=2035-12-25<br><br>

	-d = To modify the directory for any existing user account.<br>
	-e = <br>
	-g = Change the primary group for a User.<br>
	-G = To add a supplementary groups.<br>
	-a = To add anyone of the group to a secondary group.<br>
	-l = To change the login name from tecmint to tecmint_admin.<br>
	-L = To lock the user account. This will lock the password so we can’t use the account.<br>
	-m = moving the contents of the home directory from existing home dir to new dir.<br>
	-p = To Use un-encrypted password for the new password. (NOT Secured).<br>
	-s = Create a Specified shell for new accounts.<br>
	-u = Used to Assigned UID for the user account between 0 to 999.<br>
	-U = To unlock the user accounts. This will remove the password lock and allow us to use the user account.<br>
