# 🚀 AWS Three-Tier Enterprise Web Application

## 📖 Overview

This project demonstrates the deployment of a secure and scalable Three-Tier Enterprise Web Application on Amazon Web Services (AWS). The architecture separates the application into Presentation, Application, and Database layers, following AWS best practices for security, scalability, and high availability.

The project focuses on designing a production-style cloud infrastructure using Amazon VPC, EC2, RDS, Security Groups, Route Tables, Internet Gateway, and NAT Gateway.

---

# 🎯 Objectives

- Design a secure three-tier architecture.
- Separate Web, Application, and Database layers.
- Configure networking using Amazon VPC.
- Secure communication using Security Groups.
- Deploy an Apache Web Server.
- Connect Application Server with Amazon RDS.
- Follow AWS networking best practices.

---

# ☁ AWS Services Used

- Amazon VPC
- Amazon EC2
- Amazon RDS
- Internet Gateway
- NAT Gateway
- Route Tables
- Security Groups
- IAM
- Application Load Balancer (Optional)
- Auto Scaling (Optional)
- Amazon CloudWatch (Optional)

---

# 🏗 Architecture

(Add architecture image here)

---

# 🔄 Request Flow

Internet

↓

Internet Gateway

↓

Public Route Table

↓

Public Subnet

↓

Application Load Balancer (Optional)

↓

Web Server (EC2)

↓

Private Subnet

↓

Application Server (EC2)

↓

Amazon RDS Database

---

# 🏢 Architecture Layers

## Presentation Layer

- Internet Gateway
- Public Subnet
- Web Server
- Load Balancer

---

## Application Layer

- Application Server
- Private Subnet

---

## Database Layer

- Amazon RDS
- Private Subnet

---

# 🔐 Security Design

- Public access only to Web Server
- Application Server deployed in Private Subnet
- Database deployed in Private Subnet
- Security Groups restrict traffic between layers
- IAM used for secure resource access

---

# ⚙ Project Setup

### Step 1

Create Amazon VPC

### Step 2

Create Public and Private Subnets

### Step 3

Attach Internet Gateway

### Step 4

Configure Route Tables

### Step 5

Launch EC2 Web Server

### Step 6

Launch EC2 Application Server

### Step 7

Create Amazon RDS Database

### Step 8

Configure Security Groups

### Step 9

Test End-to-End Connectivity

---

# 📸 Screenshots

## VPC

(Add Screenshot)

---

## Public Subnet

(Add Screenshot)

---

## Private Subnet

(Add Screenshot)

---

## Internet Gateway

(Add Screenshot)

---

## Route Table

(Add Screenshot)

---

## Security Groups

(Add Screenshot)

---

## EC2 Web Server

(Add Screenshot)

---

## EC2 Application Server

(Add Screenshot)

---

## Amazon RDS

(Add Screenshot)

---

## Load Balancer (Optional)

(Add Screenshot)

---

# ⚠ Challenges Faced

- Designing secure networking
- Configuring Security Groups
- Route Table configuration
- EC2 to RDS connectivity
- Private subnet internet access
- IAM permissions

---

# 📚 Key Learnings

- AWS VPC Networking
- Public & Private Subnets
- Internet Gateway
- NAT Gateway
- EC2 Deployment
- Amazon RDS
- Route Tables
- Security Groups
- Three-Tier Architecture Design
- AWS Best Practices

---

# 🚀 Future Improvements

- Auto Scaling
- Application Load Balancer
- CloudWatch Monitoring
- AWS WAF
- Route53
- SSL using AWS Certificate Manager
- CI/CD using CodePipeline
- Infrastructure as Code using Terraform

---

