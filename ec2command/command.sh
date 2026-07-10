#!/bin/bash

dnf update -y

dnf install httpd php php-mysqlnd mariadb105 -y

systemctl start httpd
systemctl enable httpd

chown -R ec2-user:ec2-user /var/www/html
chmod -R 755 /var/www/html