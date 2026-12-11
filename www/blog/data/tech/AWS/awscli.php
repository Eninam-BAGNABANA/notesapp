<h3>aws cli</h3>

<h4>Installation</h4>
<text ID="cmd">
$ curl "https://awscli.amazonaws.com/awscli-exe-linux-x86_64.zip" -o "awscliv2.zip<br>
$ unzip awscliv2.zip<br>
$ sudo ./aws/install<br>
$ aws --version<br>
</text>

<h4>Configuration</h4>

Requirements : IAM User aws cli Access key ID and secret
<pre>

[admin@ip-172-31-37-139 ~]$ aws configure
AWS Access Key ID [None]: ■■■■■■■■■■
AWS Secret Access Key [None]: ■■■■■■■■■■
Default region name [None]: us-east-2
Default output format [None]:


	
[admin@ip-172-31-37-139 ~]$ cat .aws/credentials
[default]
aws_access_key_id = ■■■■■■■■■■
aws_secret_access_key = ■■■■■■■■■■



[admin@ip-172-31-37-139 ~]$ cat .aws/config
[default]
region = us-east-2
</pre>