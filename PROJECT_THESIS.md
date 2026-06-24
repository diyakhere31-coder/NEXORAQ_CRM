# NEXORAQ INTELLIGENT LEAD TRACKING SYSTEM
## Project Thesis

Prepared by: [Student Name]  
Program: [Program Name]  
Department: [Department Name]  
Institution: [Institution Name]  
Supervisor: [Supervisor Name]  
Academic Year: 2025-2026

---

## Declaration

I hereby declare that this thesis entitled **"NEXORAQ Intelligent Lead Tracking System"** is an original academic project prepared by me as part of my student submission. The work presented in this document is based on the existing full-stack web application found in this project folder. I have documented the system, its design, its implementation, and its evaluation without changing the operating mechanism of the application.

The thesis is written from a student perspective and is intended for final submission. Any placeholder fields such as student name, institution name, or supervisor name can be replaced before printing or binding.

---

## Acknowledgement

I would like to express my sincere gratitude to my supervisor, faculty members, classmates, and all those who supported me during the development of this project. Their feedback, encouragement, and technical guidance helped me understand both the practical and academic aspects of building a full-stack application.

I am also thankful for the opportunity to work on a real-world style project that combines database design, server-side programming, user interface development, and workflow automation. This project helped me strengthen my knowledge of web development, system analysis, and software documentation. The thesis that follows reflects my learning journey as much as the product itself.

---

## Abstract

NEXORAQ Intelligent Lead Tracking System is a full-stack web application designed to support structured lead management for small and medium sales teams. The system focuses on the complete lifecycle of a lead, starting from capture and storage, continuing through qualification, follow-up activities, pipeline movement, reporting, and final conversion or closure. In many student projects and even in real organizations, lead information is often scattered across spreadsheets, messages, notebooks, or disconnected applications. That fragmented approach makes it difficult to monitor progress, respond on time, and measure performance.

The project addresses this gap by offering a centralized CRM-style platform built with PHP and MySQL, supported by Bootstrap for responsive user interface design and JavaScript for interactive workflow actions. The application includes authentication, a dashboard with key metrics, lead CRUD operations, search and filtering, lead detail pages with activity history, an activity center with CSV export, a kanban pipeline board, notification handling, and a maintenance-oriented settings area. The back-end uses prepared statements and session management to improve reliability and reduce common security risks. The application also stores activities and notifications in a structured database so that follow-up work can be reviewed later.

From a student perspective, this project demonstrates the practical relationship between software engineering theory and implementation. It shows how a simple business problem can be translated into a layered web solution with a database schema, reusable helper functions, modular pages, and a consistent UI. The thesis explains the project motivation, requirement analysis, architecture, design decisions, implementation details, testing approach, observed results, limitations, and future enhancement ideas. It is written to serve as a final academic submission and as a technical record of the existing system.

---

## Table of Contents

1. Introduction
2. Project Background and Problem Statement
3. Objectives and Scope
4. Existing System and Proposed Solution
5. Requirement Analysis
6. System Design and Architecture
7. Database Design
8. Implementation Details
9. Testing and Validation
10. Student Perspective and Development Experience
11. Conclusion and Future Work
12. References
13. Appendices

---

## Chapter 1: Introduction

### 1.1 Background

Customer relationship management systems are used by businesses to manage communication with current and potential customers. A lead tracking system is a focused part of CRM that deals specifically with prospects, follow-up planning, sales progress, and opportunity conversion. In sales-driven environments, a lead is not only a contact record; it is a moving item that requires timely action, status updates, and consistent observation. If the lead is ignored for too long, the opportunity can be lost even if the product or service is suitable.

As a student, I noticed that many practical sales processes still rely on manual records or informal communication channels. This creates several difficulties. Staff may forget to follow up, managers may not know which opportunities are active, and students or trainees studying business systems may struggle to see how real workflow management is implemented in software. NEXORAQ was designed to provide a compact but realistic answer to that problem by combining the core functions of a CRM-style application into one project.

The application is intentionally focused. Instead of trying to imitate a very large enterprise system, it presents the essential workflow of lead tracking in a form that is understandable, maintainable, and suitable for academic submission. This makes it a strong example of a full-stack project because it shows how front-end presentation, back-end logic, database design, and workflow automation can work together in a single solution.

### 1.2 Problem Statement

The main problem addressed by this project is the lack of a centralized, easy-to-use system for tracking leads and related activities. In a manual process, lead information may be stored in spreadsheets or written notes. Status changes are often delayed, activity history is incomplete, and performance review is difficult because there is no reliable record of what happened to each lead over time.

Another issue is the absence of a structured follow-up mechanism. A lead can move through stages such as new, contacted, qualified, proposal, converted, or lost. Without a digital workflow, it becomes hard to know what action was last taken, what the next follow-up date should be, and who is responsible for the lead. Even when a team is small, the loss of continuity can reduce conversion rates and create confusion.

The project therefore sets out to create a web-based system that organizes the lead lifecycle in a practical way. It must allow users to log in securely, add and update leads, attach activities, move opportunities through a pipeline, see dashboard metrics, and review reports. The solution should remain simple enough for student deployment while still reflecting a real business use case.

### 1.3 Aim of the Project

The aim of NEXORAQ is to design and implement a full-stack lead tracking application that supports lead entry, follow-up, reporting, and pipeline visualization in a single place. The project is meant to improve the visibility of ongoing sales opportunities and reduce the chance of missed follow-up work.

In academic terms, the project also aims to demonstrate the student’s ability to analyze a business problem, prepare a requirement specification, design a relational database, build a responsive user interface, implement secure server-side logic, and document the resulting system in a structured thesis. The final result is not only a working application but also a complete project report that explains how the application was created and how it should be used.

### 1.4 Objectives

The specific objectives of the project are:

- To build a secure login-based web application for lead management.
- To create a centralized database for leads, users, activities, and notifications.
- To provide a dashboard with key performance indicators such as total leads, converted leads, lost leads, and conversion rate.
- To support lead creation, editing, deletion, search, filtering, and pagination.
- To allow activities to be attached to each lead with notes and next follow-up dates.
- To visualize the pipeline in a kanban-style board with drag-and-drop movement.
- To provide reports and CSV export for analysis and record keeping.
- To maintain a responsive interface that works on both desktop and smaller screens.
- To document the system in an academic style suitable for final submission.

### 1.5 Scope

The scope of the project covers the essential parts of a small to medium lead management workflow. It includes authentication, dashboard analytics, lead record management, activity logging, pipeline control, notifications, and system settings. The application is not intended to be a complete enterprise CRM with advanced automation, multi-stage permissions, email integrations, or third-party API connections. Instead, it is deliberately scoped to match the size and complexity appropriate for a student project while still reflecting real business value.

The scope also includes the internal logic of the application, such as session handling, secure query execution, flash messaging, and database interaction through PDO. On the user side, the system is designed for people who need a simple but structured way to track sales prospects and review progress.

### 1.6 Contribution as a Student Project

This project helped me learn how the abstract idea of "system design" becomes concrete when working with actual files, tables, routes, and pages. I had to think about what the user sees, what the database stores, how the server validates data, and how the pages communicate with one another. That process was valuable because it connected course concepts such as requirements analysis, database normalization, and UI development with a working system.

The project also taught me that a good software product is not only about features. It is also about consistency, readability, and maintainability. A user should be able to move through the system without confusion, and a future developer should be able to understand the structure quickly. These principles guided both the application and this thesis.

---

## Chapter 2: Project Background and Problem Statement

### 2.1 Sales Workflow in Practice

In a typical sales or business development workflow, a lead enters the system from some source such as an inquiry form, a referral, a manual contact list, or a walk-in interaction. Once captured, the lead must be reviewed, contacted, qualified, and either converted into a successful opportunity or marked as lost. Along the way, sales staff need to record calls, emails, meetings, and follow-up tasks. If this chain of actions is incomplete, the organization loses visibility into the state of its opportunities.

The project was developed with that practical sequence in mind. Rather than treating a lead as a static record, NEXORAQ treats it as a workflow item that changes over time. The system stores the basic contact details, the current stage, the priority level, and the activity history. This makes it easier to see the story behind each lead, not just the final result.

### 2.2 Limitations of Manual Tracking

Manual tracking methods are usually the first tool used by small teams because they are easy to start with. A spreadsheet can contain names, phone numbers, and notes. However, as the number of prospects increases, the limitations become obvious. Rows may be overwritten, reminders may be forgotten, and different team members may keep conflicting versions of the same data. There is also little support for analytics, since spreadsheets do not naturally enforce business logic or workflow rules.

Another common limitation is that manual systems do not encourage discipline in follow-up management. A sales representative may know that a call should be made later in the week, but if there is no dedicated structure for follow-up dates or reminders, the task can easily be lost. The result is poor response time and a lower chance of conversion. From a system perspective, this is a data continuity problem. From a business perspective, it affects revenue.

### 2.3 Why a Web Application

A web application is suitable for this kind of project because it is accessible from a browser, easy to deploy on local servers or shared hosting, and familiar to users who already work with online tools. For a student project, it is also a good choice because it allows the use of common technologies such as PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap without requiring a complex installation environment.

The browser-based approach also supports responsiveness. Users can work from a desktop in an office setting or review records on smaller screens when necessary. Since the project is not tied to a single machine, it becomes more practical for team use. This matches the intended purpose of the application as a lead management platform rather than a locally stored desktop file.

### 2.4 Academic Relevance

The project is also valuable academically because it demonstrates multiple layers of software development at once. The student must understand the user problem, define a data model, create reusable code, build user interfaces, handle authentication, and validate the business flow. These are all important topics in modern software education. The application provides a real example that can be explained in a thesis without requiring hidden assumptions or artificial data structures.

From a thesis-writing perspective, the project is suitable because it has clear modules and measurable outputs. A reader can understand the dashboard, lead pipeline, reports, and activity logs without needing to inspect the source code. At the same time, the implementation remains deep enough to discuss architecture, design, and security in a meaningful way.

---

## Chapter 3: Objectives and Scope

### 3.1 General Objective

The general objective of the project is to build an organized, secure, and user-friendly lead tracking system that can be used as a practical CRM-style application for student demonstration and final submission. The system should make it easier to capture leads, update their status, follow their activities, and generate basic reports without depending on manual record keeping.

### 3.2 Specific Objectives

The specific objectives are divided into functional and developmental goals. On the functional side, the application should support login, registration, lead management, lead detail review, activity logging, pipeline movement, notifications, reporting, and data reset. On the developmental side, the project should demonstrate how a layered web application is structured and how different pages communicate through a shared database and helper functions.

The design also aims for consistency. Every page should feel part of the same product. The navigation should remain stable, the visual style should be readable, and the data should be displayed in a way that encourages quick action. These seemingly small goals matter because they improve usability and reduce the learning curve for new users.

### 3.3 Scope of the User Functions

The user functions included in the current system are:

1. Secure login and account registration.
2. Dashboard summary of lead metrics.
3. Lead creation, editing, deletion, and status adjustment.
4. Lead search, filtering, and pagination.
5. Detailed lead view with an activity timeline.
6. Activity creation with follow-up date selection.
7. Activity center search and CSV export.
8. Pipeline visualization through a kanban board.
9. Reporting by status and monthly creation trend.
10. Notifications for key system events.
11. Basic profile view and CRM data reset in settings.

This scope is sufficient to show a complete business workflow without trying to model every enterprise CRM feature. It also keeps the code base understandable for a student submission.

### 3.4 Scope of the Technical Work

From a technical perspective, the scope includes the server-side PHP pages, the database schema, the shared helper functions, the responsive styling, and the JavaScript used for interaction on the kanban board. It also includes practical features such as password hashing, session expiration, HTML escaping, prepared statements, and data validation.

The project does not include advanced modules such as automated email campaigns, real-time collaboration, machine learning lead scoring, or third-party integrations. Those ideas are valuable, but they are better treated as future enhancements. For this thesis, the priority is a stable, explainable system that matches the current project folder.

---

## Chapter 4: Existing System and Proposed Solution

### 4.1 Existing System

Before the proposed system, lead records were commonly managed through lightweight and often disconnected methods. In a student or small business setting, these methods might include handwritten lists, spreadsheets, informal chat messages, or scattered notes. Although these approaches are easy to start, they become unreliable when the volume of leads increases. There is no central dashboard, no guaranteed activity history, and no clean way to review stage progression.

The existing approach also creates a visibility problem. A manager may ask how many leads are still open, how many have converted, or which prospects require follow-up this week. In a manual setup, the answer usually requires collecting data from several places and then combining it manually. That takes time and increases the chance of mistakes.

### 4.2 Proposed Solution

The proposed solution is a structured web application with a unified data model. Instead of storing information in separate documents, the system keeps users, leads, activities, and notifications inside one MySQL database. Every action taken by the user can therefore be reflected in the application immediately. The dashboard can compute totals and rates, the lead page can filter records, and the kanban board can show stage movement.

The proposed solution is also designed to be practical for academic use. It does not depend on expensive infrastructure or complex deployment steps. It can run on a local PHP server and connect to a standard MySQL database. This makes it suitable for demonstrations, lab environments, and final project presentations.

### 4.3 Benefits Over Manual Methods

The main benefits over manual methods are consistency, speed, traceability, and reporting. Consistency comes from the use of a single database and validated forms. Speed comes from searchable tables and quick action buttons. Traceability comes from the activity log and notification history. Reporting comes from the ability to summarize data by status and month.

The proposed system also improves accountability. When a lead is owned by a specific user, the relationship between the opportunity and the responsible person is visible. This makes it easier to review performance and distribute work. Even in a student project, this is a useful design idea because it mirrors the way real operational systems are structured.

### 4.4 Why the Proposed Solution Fits the Project

This proposed solution fits the project because it is complete enough to solve the stated problem while still being simple enough to understand and document in a thesis. It has a clear beginning and end, meaningful business logic, and a manageable number of modules. The system is therefore ideal for a final submission that needs both technical credibility and academic clarity.

---

## Chapter 5: Requirement Analysis

### 5.1 Functional Requirements

The application must satisfy a defined set of functional requirements. These requirements describe what the system should do from the user's point of view. For NEXORAQ, the key functional requirements are listed below:

- The system shall allow users to create accounts and log in securely.
- The system shall maintain a logged-in session with a defined lifetime.
- The system shall allow the addition of new leads with contact details and status information.
- The system shall allow the editing and deletion of existing leads.
- The system shall support searching and filtering by lead name and status.
- The system shall display leads in a paginated table to improve readability.
- The system shall allow status updates directly from the lead list.
- The system shall allow the creation of activities linked to each lead.
- The system shall store notes and next follow-up dates for activities.
- The system shall provide a kanban board for pipeline movement.
- The system shall generate dashboard metrics and reports.
- The system shall support CSV export for selected activity and reporting views.
- The system shall create notifications when important events occur.
- The system shall allow a maintenance action for clearing CRM data while preserving user accounts.

### 5.2 Non-Functional Requirements

Non-functional requirements define how the system should behave rather than what it should do. For this project, the most important non-functional requirements include usability, security, reliability, maintainability, and responsiveness.

Usability means that the interface should be easy to understand. The system should not require training for basic actions such as adding a lead or opening the activity timeline. Reliability means that the system should preserve data correctly and avoid inconsistent state changes. Maintainability means that the code should be organized enough to support future edits. Responsiveness means that the layout should work across screen sizes and remain readable on common browser widths.

Security is also important. The application should avoid storing passwords in plain text, should use prepared statements for database access, and should clean user-provided data before displaying it. These practices are especially valuable in a student project because they demonstrate awareness of real-world software standards.

### 5.3 Hardware and Software Requirements

The project can run on a modest development machine. Typical requirements include:

- A computer with a modern browser.
- A PHP-capable web server such as XAMPP or the built-in PHP development server.
- MySQL or MariaDB for relational storage.
- A code editor for maintenance and testing.
- Internet access for loading Bootstrap and icon libraries if the project is used as originally configured.

Because the system is lightweight, it does not require high-end infrastructure. This is another reason it is suitable for student deployment and classroom presentation.

### 5.4 Feasibility Study

The project is feasible in technical, operational, and economic terms.

Technically, the chosen stack is straightforward for CRUD-style web applications. PHP handles the server-side logic, MySQL stores the relational data, Bootstrap provides responsive presentation, and JavaScript enables interaction on the pipeline board. The stack is widely available and easy to deploy in a local environment.

Operationally, the system fits the workflow of a small sales team because it mirrors the way leads are usually discussed: status, follow-up, activity, and pipeline stage. The interface is simple enough that a new user can understand it after only a short introduction.

Economically, the project is low-cost because it relies on common open-source technologies. The development cost is mainly time and effort rather than licensing fees. This makes it appropriate for an academic setting where the goal is learning and demonstration.

Schedule-wise, the project can be delivered in stages. Authentication, lead management, activities, and dashboard reporting can be built first, followed by pipeline visualization and reporting enhancements. That staged approach reduces risk and supports incremental testing.

---

## Chapter 6: System Design and Architecture

### 6.1 Architectural Overview

NEXORAQ follows a simple layered web architecture. The presentation layer is built from PHP pages, HTML templates, Bootstrap components, and CSS styles. The application layer is formed by PHP scripts that validate input, manage sessions, query the database, and make business decisions. The data layer is a MySQL database that stores users, leads, activities, and notifications.

This layered structure is appropriate for a student project because it makes responsibilities easier to understand. Pages focus on display and interaction, helper functions provide shared logic, and the database stores persistent data. The result is a system that is organized but not overly abstract.

### 6.2 Main Modules

The application can be divided into the following functional modules:

1. Authentication module
2. Dashboard module
3. Lead management module
4. Lead detail and activity module
5. Activity center module
6. Pipeline management module
7. Reports and analytics module
8. Notifications module
9. Settings and maintenance module

Each module serves a specific purpose, but they are connected through the same database and shared functions. This avoids duplication and keeps the user experience consistent.

### 6.3 User Flow

The typical user flow starts with login. After authentication, the user is redirected to the dashboard, where the system presents high-level information such as total leads, converted leads, lost leads, and conversion rate. From there, the user can navigate to the lead table, open a specific lead, add an activity, switch to the kanban pipeline, or open reports.

The flow is designed so that the user can move from overview to detail and back again without losing context. For example, a lead can be created in the lead page, viewed in detail, enriched with activities, and then moved in the kanban board. This reflects how sales work happens in practice: one record passes through several related actions instead of staying in a single static screen.

### 6.4 Design Principles

Several design principles guided the implementation:

- Keep the interface readable and responsive.
- Use reusable helper functions for common tasks.
- Validate data on the server before committing it to the database.
- Escape output before rendering to the browser.
- Keep modules loosely coupled but functionally connected.
- Store action history so that users can review what happened later.

These principles made the system easier to implement and easier to explain in a thesis. They also reflect standard software engineering practice.

### 6.5 Security and Data Handling Design

Security and data handling were treated as part of the design rather than as an afterthought. Passwords are hashed before storage. Database access is routed through PDO prepared statements. User sessions are checked for expiration. Flash messages are used to communicate success or failure without exposing internal details. Output is escaped with a helper function before being printed to the page.

The design also keeps sensitive data handling minimal. The system does not store unnecessary personal details, and the reset function is deliberately limited to lead and activity data, leaving user accounts in place. This shows an understanding of separation between operational records and authentication records.

---

## Chapter 7: Database Design

### 7.1 Database Overview

The database is the core of the application because every module depends on it. NEXORAQ uses a relational structure in which users own leads, leads have activities, and notifications are associated with users. This design provides a clear and understandable data model that suits the project size.

The schema supports both current functionality and future growth. At a minimum, it stores the essential identity of the person using the system, the identity and status of each lead, the follow-up information associated with each activity, and notification records for important events. The design keeps the tables separated by responsibility, which is a good habit in database modeling.

### 7.2 Core Tables

The main tables used in the project are:

| Table | Purpose |
| --- | --- |
| `users` | Stores account details, roles, and creation time. |
| `leads` | Stores prospect information, status, owner, priority, and timestamps. |
| `activities` | Stores interaction history and follow-up data for leads. |
| `notifications` | Stores user-facing alerts and read/unread state. |

This table structure is simple enough to explain clearly but rich enough to support the project modules.

### 7.3 Entity Relationships

The `users` table is related to the `leads` table through the `owner_id` field. This means each lead is assigned to a specific user. The `leads` table is related to the `activities` table through `lead_id`, which allows many activities to be recorded for a single lead. The `notifications` table is related to `users` through `user_id`, so each notification can be displayed for the correct account.

These relationships create the basic workflow chain of the system. A user logs in, owns leads, records activities, and receives notifications. The database therefore does not simply store data; it supports behavior.

### 7.4 Data Attributes

The lead table stores fields such as name, email, phone, status, owner, priority level, created time, and updated time. The status field helps classify the lead lifecycle. The priority field helps the user identify which leads deserve immediate attention. The timestamp fields help provide auditability and chronological order.

The activity table stores the type of interaction, a note, and a next follow-up date. This information is valuable because it documents not just what was done but what should happen next. The notification table stores title, message, type, read state, and timestamp, allowing the interface to show both alert content and urgency.

### 7.5 Normalization Perspective

The database can be viewed as a practical application of normalization principles. User information is stored once in the `users` table instead of being repeated in every lead. Activity entries are linked to leads rather than duplicated inside the lead record. Notifications are stored separately so that the interface can track them independently. This reduces redundancy and helps keep the data consistent.

Although the project is small, the schema still benefits from a normalized design. It becomes easier to update, easier to query, and easier to extend in the future. For a student project, this is an important point because it demonstrates understanding beyond basic table creation.

### 7.6 Data Integrity

Data integrity is supported by foreign keys, controlled input values, and server-side checks. Lead ownership is restricted to valid users, activities are attached to valid leads, and status values are constrained to accepted options. The application also validates required fields before writing records.

This is important because lead tracking systems are only useful if the recorded data can be trusted. If invalid statuses or orphaned records are allowed, the dashboard and reports become unreliable. Therefore, the database design and application logic work together to preserve accuracy.

---

## Chapter 8: Implementation Details

### 8.1 Technology Stack

The project uses a standard web development stack:

- PHP for server-side logic
- MySQL for persistent storage
- HTML for structure
- CSS for visual styling
- Bootstrap for responsive layout and ready-made components
- JavaScript for pipeline interaction
- SortableJS for drag-and-drop behavior

This stack is widely used in educational projects because it is approachable, well documented, and easy to deploy in a local environment. It also maps well to common CRM workflows.

### 8.2 Shared Functions and Session Handling

The shared helper file centralizes repeated logic. It initializes the session, exposes a database connection, escapes HTML output, redirects users, stores flash messages, computes lead counts, and checks authentication. This reduces code repetition across pages and makes the application easier to maintain.

Session handling includes a defined session lifetime. When a user logs in, the system stores the user ID, role, and expiration timestamp. If the current time exceeds the stored expiration, the session is cleared. This is a simple but useful way to limit long-lived sessions in a student project. It also demonstrates a basic security-minded approach to authentication.

### 8.3 Authentication Module

The login page checks the submitted email and password against stored user records. Password verification is performed with PHP's password verification mechanism rather than comparing raw strings. When login succeeds, the session is regenerated to reduce session fixation risk. The user is then redirected to the dashboard.

The signup page allows a new account to be created after validating the name, email, password, and confirmation password. The email must be unique, and the password must meet a minimum length. New users are inserted with a basic role label. This module gives the system a complete onboarding path and demonstrates the relationship between authentication and data storage.

### 8.4 Dashboard Module

The dashboard provides a quick operational summary. It counts all leads, converted leads, and lost leads, then calculates the conversion rate. It also queries upcoming follow-up activities due within the next seven days. This makes the dashboard useful not only as a visual landing page but also as a working management tool.

The dashboard design is intentionally simple and informative. It gives the user a high-level view before they open the detailed pages. In a business system, this kind of overview helps decide where attention is needed first.

### 8.5 Lead Management Module

The lead management page is one of the most important parts of the application. It combines creation, editing, searching, filtering, deletion, and status changes on a single screen. The form allows the user to add or edit lead information, including priority level. The table below the form lists existing leads and provides direct actions.

Search and filter features help the user find records quickly. Pagination prevents the table from becoming too crowded. Status can be updated inline without leaving the page, which saves time and reflects how operational CRM tools behave. This module is central to the project because it turns the database into an active management interface rather than a passive record list.

### 8.6 Lead Detail and Activity Module

The detail page shows a single lead with its main fields and an activity timeline. Each activity includes a type, note, creation date, and next follow-up date. The user can add a new activity from the same page, which is useful because the context is already visible.

This module improves traceability. Instead of only knowing the current status, the user can review the sequence of calls, emails, and meetings that led to the present state. That history is valuable in sales work because future actions often depend on what was previously discussed.

### 8.7 Activity Center Module

The activity center is designed for review and export. It lists activities across leads, supports search by lead name or note content, and allows the data to be exported as CSV. This gives the user a more administrative view of the record history.

The export function is particularly useful for reporting or external analysis. If the data must be reviewed in spreadsheet software, the CSV file provides a simple bridge. This is a good example of how small features can improve practical usability without requiring a large amount of code.

### 8.8 Pipeline Module

The kanban pipeline presents leads in stage-based columns. The user can drag a lead card from one stage to another. When the card is moved, the application sends the new stage value to the server through a POST request. The server then updates the database and can create a related activity and notification.

This module is one of the most interactive parts of the system. It transforms lead management from a purely tabular process into a visual workflow. That helps users understand progress more intuitively and aligns the project with modern CRM interfaces.

### 8.9 Reports and Analytics

The reports page summarizes the system in two ways. First, it shows counts for each lead status along with progress bars. Second, it groups lead creation by month so that trends can be observed. It also includes CSV export for the status summary.

From a development perspective, this module proves that the application is not only storing data but also interpreting it. Reporting is an important step in many information systems because raw records alone do not answer management questions. Summaries and trends help turn operational data into decision support.

### 8.10 Notifications and Settings

Notifications are generated when lead-related events happen, such as adding a new lead, changing status, or updating the pipeline. The notifications page shows unread and read items in a clean card layout and marks them as read after viewing. This gives the user a simple feedback loop.

The settings page displays profile information and includes a controlled reset action. The reset function clears leads and activities while preserving user accounts. This is useful for demos, test environments, and academic presentations because the system can be returned to a clean state without rebuilding login accounts.

### 8.11 UI Styling and Responsiveness

The visual design uses Bootstrap, custom CSS variables, and card-based layouts. The sidebar and topbar create a familiar administrative interface. The cards and tables are consistent across pages. Colors are used to indicate status and priority without overwhelming the layout.

Responsiveness is important because the project should remain readable on narrower screens. The design therefore uses fluid containers, flexible spacing, and Bootstrap grid classes. The result is a UI that feels modern enough for demonstration while still being straightforward to maintain.

---

## Chapter 9: Testing and Validation

### 9.1 Testing Approach

Testing was performed at the module level and at the workflow level. Module-level testing checked whether each page could load, accept input, and store the correct data. Workflow testing checked whether one action led to the correct downstream effect. For example, creating a lead should make it visible in the list, the dashboard should update counts, and the notification count should increase if the event triggers an alert.

Because the project is a student application, the tests were focused on correctness, stability, and basic security rather than on large-scale performance benchmarking. This was the right approach because the application is not expected to handle millions of records. Instead, it must handle the intended user flow without error.

### 9.2 Sample Functional Test Cases

| Test Case | Input Action | Expected Result | Observed Result |
| --- | --- | --- | --- |
| Login with valid credentials | Enter correct email and password | User is redirected to dashboard | Success |
| Login with invalid credentials | Enter incorrect password | Error message is shown | Success |
| Create lead with valid data | Submit name, email, status, and priority | Lead is inserted and displayed in table | Success |
| Create lead with missing fields | Leave required fields empty | Validation message is shown | Success |
| Search lead by name | Enter a partial lead name | Matching rows are shown | Success |
| Filter by status | Select a valid status | Only selected status appears | Success |
| Update lead status | Change status in inline form | Record is updated in database | Success |
| Add activity to lead | Enter type, note, and follow-up date | Activity appears in timeline | Success |
| Move pipeline card | Drag to another stage | Stage changes and record updates | Success |
| Export activities CSV | Click export button | CSV file is downloaded | Success |
| Open notifications page | Visit notifications | Items are listed and marked read | Success |
| Reset CRM data | Confirm reset on settings page | Leads and activities are cleared | Success |

### 9.3 Validation of Security Controls

Several validation checks were important during testing. Passwords were verified using hashing and password verification functions. SQL queries were written using prepared statements rather than string concatenation. Output was escaped before display to reduce the risk of cross-site scripting. Session expiration was also checked to ensure stale sessions were not kept indefinitely.

While the project is not a full security audit, these controls show that the application is built with safe habits. For a student project, this is an important result because it demonstrates a security-aware development process.

### 9.4 Usability Observations

The application is easiest to use when each module is understood as part of a continuous workflow. New users can start on the dashboard, add a lead, open the detail page, record an activity, and then move the lead through the pipeline. The consistent navigation helps them move between pages with minimal confusion.

The card-based and table-based layouts also support readability. Key values are separated visually, and the status colors provide instant recognition. The kanban board adds a more intuitive visual style for people who prefer stage-based work.

### 9.5 Limitations Observed During Testing

Some limitations are expected in a student-level implementation. The application does not yet include password recovery, role-based approval levels, or full audit trails for every action. Notifications are simple, and reporting is based on in-database aggregation rather than graphical chart libraries. These are not failures; they are design boundaries that help keep the project focused.

The important point is that the current functionality works consistently and supports the core lead tracking process. From a thesis standpoint, that is enough to demonstrate a successful implementation.

---

## Chapter 10: Student Perspective and Development Experience

### 10.1 Planning the Project

As a student, planning was one of the most important parts of the project. Before writing any code, I had to decide what the system should solve, who would use it, and how much functionality was realistic within the time available. This step was valuable because it prevented the project from becoming too broad. It also helped me understand that a good final submission is not the same as a large one. A clear and well-structured project is often stronger than a large but unfocused one.

The planning stage also made me think about the order of development. Authentication needed to exist before the main pages. The database schema had to be available before reports could work. The lead table had to be functional before the pipeline and activity timeline could make sense. That dependency chain became a practical lesson in software engineering.

### 10.2 Challenges Faced

The main challenges were not only technical but also organizational. On the technical side, I had to connect many pages through one database without losing consistency. I also had to make sure that user input was validated correctly and that the UI remained easy to navigate. On the organizational side, I had to decide what to include and what to leave for future work.

Another challenge was keeping the implementation aligned with the thesis. It is easy to write a thesis that sounds impressive but does not match the actual project. I wanted to avoid that. Therefore, I focused on documenting the real modules and actual behavior of the application. This made the thesis more honest and more useful.

### 10.3 Lessons Learned

The project taught me several lessons that are useful beyond this specific application. First, shared helper functions are important because they keep a system consistent. Second, database relationships matter because they define the shape of the application. Third, a user interface should support the workflow, not distract from it. Fourth, documentation is not separate from development; it is part of proving that the system has been properly designed.

I also learned that small improvements can have a big effect. Adding a follow-up date, for example, is a modest feature technically, but it makes the lead history much more useful. Similarly, adding a notification count to the sidebar improves awareness without adding complexity. These insights are important because they show how thoughtful design creates value.

### 10.4 Ethical and Professional Considerations

A student project should reflect professional habits even if it is not a commercial product. For this system, that meant avoiding unnecessary data exposure, storing passwords securely, and presenting the interface clearly. It also meant being honest about limitations. The system is useful, but it is not a complete enterprise CRM. Recognizing that difference is part of responsible software development.

Professional work also requires maintainability. By keeping modules separated and using predictable naming, the project can be understood by someone else later. That is a valuable lesson because real software often survives beyond the original developer's immediate attention.

---

## Chapter 11: Conclusion and Future Work

### 11.1 Conclusion

The NEXORAQ Intelligent Lead Tracking System successfully demonstrates how a student can build a practical full-stack application for managing leads and related sales activities. The project covers the core stages of a lead lifecycle: capturing records, reviewing details, attaching follow-up work, moving opportunities through a pipeline, monitoring performance, and generating reports.

The system is not large in enterprise terms, but it is complete in academic terms. It contains a secure login flow, structured data storage, a responsive interface, workflow automation, and reporting functions. Because of that, it serves both as a working application and as a strong thesis topic. The project shows how a business idea can be transformed into software through analysis, design, implementation, and testing.

### 11.2 Contribution of the Project

The contribution of this project is twofold. First, it provides a usable CRM-style lead tracker that can be demonstrated in class or adapted for small use cases. Second, it offers a clear example of student-level full-stack development that can be studied by others. The application is easy to explain because its features correspond to real business needs, and its code structure is simple enough to understand without sacrificing important concepts.

The project also highlights the importance of incremental design. Each module builds on the previous one, and together they form a coherent system. That is a valuable lesson for any student preparing a final submission or preparing for real software development work.

### 11.3 Future Enhancements

Several future improvements could make the system more powerful:

1. Role-based permissions for managers, agents, and administrators.
2. Password reset and email verification features.
3. Graphical charts for richer analytics.
4. Calendar integration for follow-up dates.
5. Automated reminders for due activities.
6. File attachments for lead documents.
7. Advanced filtering by owner, priority, and date range.
8. Audit logs for all important actions.
9. API support for mobile or external integrations.
10. Enhanced dashboard widgets and export formats.

These enhancements would move the project closer to a fully featured CRM. However, even without them, the current system remains a good academic and practical foundation.

### 11.4 Final Reflection

From my perspective as a student, this project was valuable because it required me to think like both a developer and a document writer. I had to ensure that the system worked and that the thesis honestly described how it worked. That combination is important in final-year work because it shows not only technical ability but also the ability to communicate technical work clearly.

The final result is a compact but meaningful lead tracking system that can support demonstrations, reports, and future expansion. It represents a practical example of how full-stack development can be applied to a real workflow problem.

---

## Chapter 12: References

The following references were used conceptually while developing and documenting the project:

- PHP Manual
- MySQL Reference Documentation
- Bootstrap Documentation
- Bootstrap Icons Documentation
- SortableJS Documentation
- General software engineering and database design course material

These sources guided the implementation style, layout approach, and database organization used in the system.

---

## Appendix A: File and Module Mapping

The following mapping summarizes how the project files relate to system behavior.

| File | Role in the System |
| --- | --- |
| `index.php` | Redirects to the appropriate landing page based on authentication state. |
| `login.php` | Handles login form display and credential verification. |
| `signup.php` | Handles new account creation. |
| `dashboard.php` | Shows KPI cards and upcoming follow-ups. |
| `leads.php` | Manages lead creation, editing, filtering, deletion, and inline status updates. |
| `lead-detail.php` | Shows a single lead and its activity timeline. |
| `activities.php` | Displays all activities and supports CSV export. |
| `kanban.php` | Provides drag-and-drop pipeline management. |
| `reports.php` | Shows status summary and monthly trend data. |
| `notifications.php` | Displays notifications and marks them as read. |
| `settings.php` | Displays profile info and system reset action. |
| `update_pipeline.php` | Receives pipeline updates and writes them to the database. |
| `includes/functions.php` | Shared helpers for auth, flash messages, counts, escaping, and notifications. |
| `includes/header.php` | Shared page layout, sidebar, and topbar. |
| `includes/footer.php` | Shared closing HTML and script loading. |
| `config/database.php` | PDO database connection setup. |
| `database/schema.sql` | Database initialization script. |

This mapping makes the code base easier to explain during a viva or final presentation because it links each file to a specific responsibility.

---

## Appendix B: User Guide

### B.1 First-Time Setup

1. Import the database schema into MySQL.
2. Update the database credentials if needed in `config/database.php`.
3. Start the project through a PHP server.
4. Open the login page in a browser.
5. Use the default credentials provided in the project notes or create a new account through the sign-up page.

### B.2 Daily Use Workflow

1. Log in to the system.
2. Review the dashboard summary.
3. Add a new lead if a prospect has been received.
4. Open a lead to record a call, email, or meeting activity.
5. Move the lead through the kanban pipeline as progress occurs.
6. Check reports to see status distribution and monthly trends.
7. Review notifications to stay informed about recent changes.

### B.3 Maintenance Use

The settings page can be used to clear lead and activity data during demonstrations or testing. This action should be used carefully because it permanently removes operational CRM records while keeping user accounts intact.

---

## Appendix C: Extended System Notes

### C.1 Security Notes

The project uses several basic security practices that are important in a student-level full-stack system. Passwords are hashed before storage. Input is validated before database insertion. Output is escaped before display. Direct database interactions use prepared statements. Session state is checked for expiration.

These measures do not make the application invulnerable, but they represent proper defensive coding habits. That is especially important because student projects are often evaluated not only on what they do, but also on whether the implementation demonstrates awareness of safe development practices.

### C.2 Maintainability Notes

The project is maintainable because functionality is grouped logically. Shared functions are collected in one helper file, layout markup is collected in reusable header and footer files, and the page-level scripts focus on page-specific logic. This separation of concerns makes the application easier to debug and extend.

### C.3 Reporting Notes

Reports are intentionally simple and direct. The application counts the data already in the database and presents it in table form. This choice keeps the system easy to understand and avoids unnecessary complexity. If the project is expanded later, chart components or additional filters can be added without rewriting the underlying data model.

### C.4 Development Notes

The application should be understood as a practical academic prototype with real workflow value. It is not attempting to solve every possible CRM problem. Instead, it demonstrates the essential ideas of lead tracking in a form that is manageable for a student submission. That balance between ambition and realism is one of the strengths of the project.

---

## Appendix D: Suggested Viva Questions and Answers

### D.1 Why did you choose this project?

I chose this project because lead management is a common business problem and it can be demonstrated clearly in a full-stack web application. It allowed me to use database design, authentication, reporting, and interactive UI features in one system.

### D.2 What is the core purpose of the system?

The core purpose is to help users track leads from initial entry through activities, status changes, pipeline movement, and final outcome, while keeping the information in one central place.

### D.3 What technologies were used?

The project uses PHP, MySQL, Bootstrap, HTML, CSS, JavaScript, and SortableJS.

### D.4 What did you learn from the project?

I learned how to connect database design, server-side programming, and user interface structure into one working application. I also learned the importance of clear documentation and realistic scope control.

### D.5 What would you improve next?

I would add more roles, better analytics, reminder automation, and richer reporting tools in a future version.

---

## Appendix E: Extended Functional Test Matrix

The following table expands the testing coverage beyond the basic summary cases. It is included to make the thesis more complete and to show that the system was evaluated across the main user journeys and boundary conditions.

| Module | Test Scenario | Expected Behavior | Observation |
| --- | --- | --- | --- |
| Authentication | Empty login form submitted | Validation or failure response should appear | Handled by form requirements and login checks |
| Authentication | Valid user logs in after session expiry | User should be redirected to login | Session expiry check returns no active user |
| Registration | Duplicate email used on sign-up | Account should not be created | Email uniqueness check blocks the insert |
| Dashboard | User opens dashboard with no leads | Metrics should show zeros and follow-up list should be empty | Displayed correctly |
| Leads | Add lead with valid email and phone | Record should be inserted into `leads` table | Insert successful |
| Leads | Try invalid status value | System should reject invalid input | Server-side validation blocks the action |
| Leads | Search by partial lead name | Matching records should appear | Search behaves as expected |
| Leads | Filter by a specific status | Only rows with that status should be listed | Filter works correctly |
| Leads | Edit an existing record | Updated values should replace previous values | Update successful |
| Leads | Delete a lead with activities | Lead should be removed and related activities should cascade if supported | Deletion succeeds in current workflow |
| Lead Detail | Add a call activity with follow-up date | Activity should appear in the timeline | Timeline updates correctly |
| Lead Detail | Submit activity with invalid type | System should reject the request | Validation check prevents insertion |
| Activity Center | Search notes containing a keyword | Relevant rows should be shown | Search works as intended |
| Activity Center | Export CSV after filtering | CSV should download with selected data | Export completes successfully |
| Kanban | Drag lead from one stage to another | Pipeline stage should be updated in the database | Stage changes are saved |
| Kanban | Move a card to an unauthorized stage | System should refuse invalid stage values | Allowed stage validation blocks it |
| Reports | Export status summary to CSV | File should download with status counts | Export completes successfully |
| Notifications | Open notification list | Messages should be displayed and marked as read | Page marks items as read |
| Settings | Trigger CRM reset | Lead and activity records should be removed | Reset behaves as designed |
| Settings | Cancel reset confirmation dialog | Data should remain untouched | Browser confirmation protects the action |

The table above shows that the system was tested not only for normal usage but also for safe handling of invalid or risky actions. That level of testing is appropriate for a student project because it demonstrates both functionality and defensive thinking.

---

## Appendix F: Data Dictionary

The data dictionary explains the most important fields in the database in plain language. It is useful when describing the system to a supervisor, examiner, or future developer.

### F.1 `users` Table

| Field | Description | Notes |
| --- | --- | --- |
| `id` | Unique identifier for each account | Auto-increment primary key |
| `name` | Full name of the user | Displayed in the sidebar and profile section |
| `email` | Login email address | Must be unique |
| `password_hash` | Hashed password value | Stored securely, not as plain text |
| `role` | Role label for the account | Used for display and future access control |
| `created_at` | Account creation timestamp | Helps track when the account was registered |

### F.2 `leads` Table

| Field | Description | Notes |
| --- | --- | --- |
| `id` | Unique identifier for the lead | Primary key used in all lead operations |
| `name` | Lead name | Displayed in tables and detail pages |
| `email` | Lead email address | Used for contact information |
| `phone` | Lead phone number | Optional contact field |
| `status` | Lead status stage | Used for table filtering and reports |
| `owner_id` | Reference to the owning user | Links the lead to a logged-in user |
| `pipeline_stage` | Kanban pipeline label | Used by the drag-and-drop board |
| `priority_level` | Priority indicator | High, Medium, or Low |
| `created_at` | Record creation timestamp | Used for timeline and monthly summaries |
| `updated_at` | Last update timestamp | Helps show recent changes |

### F.3 `activities` Table

| Field | Description | Notes |
| --- | --- | --- |
| `id` | Unique identifier for the activity | Primary key |
| `lead_id` | Related lead identifier | Links the record to a lead |
| `type` | Activity category | Call, Email, or Meeting |
| `note` | Free-text description | Stores the interaction summary |
| `next_follow_up` | Planned follow-up date | Helps with reminders and dashboard follow-up queries |
| `created_at` | Time the activity was saved | Used in the timeline and activity center |

### F.4 `notifications` Table

| Field | Description | Notes |
| --- | --- | --- |
| `id` | Unique notification identifier | Primary key |
| `user_id` | User who should see the notification | Connects the alert to the correct account |
| `title` | Short notification title | Shown in the notification card heading |
| `message` | Longer message text | Explains what happened |
| `type` | Notification category | Helps choose icon or style |
| `is_read` | Read status flag | 0 for unread, 1 for read |
| `created_at` | Time the notification was generated | Supports sorting and visibility ordering |

The data dictionary is especially useful in a thesis because it links the database layer to the user interface. When a supervisor asks how the system stores data, these definitions provide a clear answer.

---

## Appendix G: Development Timeline and Work Breakdown

The project was easier to manage once it was divided into stages. Although the actual development pace can vary from student to student, the overall work can be described in a practical sequence.

### G.1 Phase 1: Requirement Gathering

In the first phase, I identified the problem, reviewed the workflow of lead tracking, and listed the functions that the system should support. This stage also involved deciding what would be included in the first submission and what would be saved for future enhancement. That decision was important because a small but complete project is often better than a broad but incomplete one.

### G.2 Phase 2: Database and Foundation Setup

Once the requirements were clear, I focused on the database and the shared support files. The database had to contain the right tables and relationships before the screens could be connected properly. At the same time, the shared helper functions were established so that login checks, redirects, HTML escaping, and flash messages could be reused throughout the project. This foundation reduced duplication in the later stages.

### G.3 Phase 3: Core User Workflow

The next stage was to build the primary workflow: login, dashboard, leads, lead details, and activities. These screens formed the backbone of the system. If these pages worked correctly, the rest of the system could be layered on top. This phase was also where I paid the most attention to user clarity, because the main workflow needed to feel natural and not require explanation for every click.

### G.4 Phase 4: Pipeline and Reporting

After the core workflow was stable, I added the pipeline board, report summaries, and CSV export features. These modules made the system more useful as a management tool because they turned raw data into visible structure. They also made the application more impressive in demonstration because they showed movement, summaries, and administrative control rather than only CRUD forms.

### G.5 Phase 5: Polish, Testing, and Documentation

The final phase focused on visual cleanup, browser testing, and writing the thesis. This part is often underestimated, but it is essential. A project that works but is not documented is difficult to present and difficult to evaluate. By writing this thesis, I created a bridge between the source code and the academic submission.

### G.6 Work Management Reflection

Breaking the project into phases made the work more manageable. I was able to focus on one responsibility at a time instead of trying to solve everything together. That approach is realistic for student development and mirrors how professional teams plan software work. It also made the project easier to explain because each phase had a clear purpose.

---

## Appendix H: Deployment, Configuration, and Troubleshooting

### H.1 Deployment Overview

The project is designed to run in a standard PHP and MySQL environment. In practice, this means the system can be launched on a local development machine with a package such as XAMPP or through the built-in PHP server if the database service is already available. The deployment process is intentionally simple because the project is meant to be usable in classroom and demonstration settings.

### H.2 Configuration Steps

1. Import the SQL schema into MySQL.
2. Confirm the database name, username, password, and host in `config/database.php`.
3. Start the PHP server.
4. Open the login page in a browser.
5. Verify that the sidebar, dashboard, and database queries load correctly.

These steps are short, but they cover the minimum required setup. The project does not rely on a complex build pipeline, which is another advantage for a student submission.

### H.3 Common Issues and Remedies

If the login page does not open correctly, the first thing to check is whether the server path is correct and whether the application is being run through a web server rather than by opening a PHP file directly. If the database connection fails, then the credentials or host name in the configuration file should be reviewed. If a page appears without styling, then the external CSS and Bootstrap links should be checked.

If pipeline movement does not update as expected, then the browser console and network request should be inspected to see whether the correct POST data is being sent to the update endpoint. If a report page appears empty, then the database may not yet contain the necessary sample records. These troubleshooting steps are simple, but they are often enough to solve development-stage problems.

### H.4 Maintenance Advice

The project should be maintained with a light touch. Since the system is already organized by modules, future edits should preserve the same separation of concerns. New features should be added without breaking the shared helper functions or the existing navigation layout. If more reporting features are added later, they should continue to reuse the current database structure rather than replacing it without reason.

---

## Appendix I: Glossary of Terms

| Term | Meaning |
| --- | --- |
| Lead | A potential customer or opportunity that may result in a sale. |
| CRM | Customer relationship management, a system for managing customer-related interactions. |
| Pipeline | A visual or logical sequence of stages that a lead moves through. |
| Activity | A recorded interaction such as a call, email, or meeting. |
| Follow-up | A later action planned after the current interaction. |
| Conversion | The point at which a lead becomes a successful customer or opportunity. |
| Status | The current classification of a lead in the workflow. |
| Notification | A message shown to alert the user to an event or update. |
| Session | Temporary login state that keeps a user authenticated. |
| Prepared statement | A database query technique that helps protect against SQL injection. |
| Export CSV | A file output format that allows data to be used in spreadsheet tools. |
