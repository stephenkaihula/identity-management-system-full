# 🔐 Identity Management System

A production-oriented **Identity & Access Management (IAM) platform** supporting authentication, multi-step identity workflows, role-based access control (RBAC), and administrative governance.

---

## 🚀 System Overview

This platform enables:

- Secure authentication (login / register / reset)
- Identity application workflows (multi-step)
- Role-based access control (RBAC)
- Staff processing dashboards
- Admin governance & reporting
- Application tracking via unique IDs

---

## 🧩 Key Modules

### 🪪 Identity Application Flow
- Multi-step form (Applicant → Address → Photo → Review → Submit)
- Passport photo validation + background processing
- Structured identity data capture

### 🔎 Application Tracking
- Lookup via tracking number
- Status lifecycle (Pending → Processing → Approved → Delivered)
- Error-aware feedback system

### 🔑 Authentication System
- Secure login & session management
- Password reset & expiration handling
- Access-controlled routes

### 🧑‍💼 Staff Processing System
- Application queue management
- Approve / Reject / Return workflows
- Status transitions and audit-ready actions

### 🛡️ Admin Control Panel
- System overview metrics
- Staff management
- Logs & reporting
- Governance controls

---

## 🖼️ Interface Gallery

### Portal Landing
![Portal Landing](screenshots/landing.png)

### Status Tracking
![Status Tracking](screenshots/status.png)

### Address Step
![Address Step](screenshots/address-step.png)

### Photo Step
![Photo Step](screenshots/photo-step.png)

### Change Password
![Change Password](screenshots/change-password.png)

### Staff Dashboard
![Staff Dashboard](screenshots/staff-dashboard.png)

### Admin Dashboard
![Admin Dashboard](screenshots/admin-dashboard.png)

---

## 🧠 Architecture

```text
Frontend (UI)
   ↓
PHP API Layer
   ↓
Business Logic Layer
   ↓
MySQL Database
```

Core Domains:
- Authentication
- Identity Applications
- RBAC (Roles & Permissions)
- Session Management
- Admin/Staff Control

---

## ⚙️ Tech Stack

- PHP (Backend)
- MySQL (Database)
- JavaScript (Frontend)
- REST-style APIs
- Session-based Auth

---

## ⚡ Engineering Highlights

- Designed **multi-step identity workflow engine**
- Implemented **role-based access control (RBAC)**
- Built **staff processing lifecycle system**
- Developed **tracking-based application lookup**
- Structured **secure authentication flows**
- Designed **admin + staff separation architecture**

---

## 📂 Project Structure

```text
identity-management-system/
├── public/
├── api/
├── core/
├── config/
├── database/
├── assets/
├── docs/
└── README.md
```

---

## ⚠️ Security Note

This is a **sanitized version**:
- No real user data
- No credentials
- No production secrets

---

## 📌 Purpose

Demonstrates:

- Backend system architecture
- Identity & access control design
- Workflow-based application systems
- Admin tooling and governance

---

## 👤 Author

**Stephen Kaihula**  
Full Stack Systems Engineer
