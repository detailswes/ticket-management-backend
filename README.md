# Ticket Management System

**Ticket Management System** is a simple, friendly web application built to help teams and individuals keep track of support requests, everyday tasks, and open issues - all in one clear, organized place.

Instead of scattering problems across email threads, chat messages, or handwritten notes, this tool gives you a single screen where every item is recorded as a **ticket**: a short title, a fuller description, and a status that shows whether work has not started, is in progress, or is finished. You can add new tickets when something comes up, update them as situations change, search when you need to find something quickly, and remove tickets that are no longer relevant.

The app is designed to be easy to approach. You sign in once with a name and a team access code, then work with your list in the browser - no special software to install on each person’s computer beyond what your technical contact sets up on the server. Whether you are handling customer support, internal IT requests, or a shared checklist for a small project, the goal is the same: **less confusion, better visibility, and a record everyone can trust.**

---

## Table of contents

1. [What is this project?](#what-is-this-project)
2. [Who is it for?](#who-is-it-for)
3. [What can you do with it?](#what-can-you-do-with-it)
4. [How it works (in plain language)](#how-it-works-in-plain-language)
5. [Understanding tickets and statuses](#understanding-tickets-and-statuses)
6. [Signing in and staying secure](#signing-in-and-staying-secure)
7. [Opening the application](#opening-the-application)
8. [Step-by-step: using the app](#step-by-step-using-the-app)
9. [Setting up on your computer (for installers)](#setting-up-on-your-computer-for-installers)
10. [Common questions](#common-questions)
11. [When something goes wrong](#when-something-goes-wrong)
12. [Project structure (overview)](#project-structure-overview)
13. [License and credits](#license-and-credits)

---

## What is this project?

This project is a **ticket management system**. Think of it like a lightweight help desk or a shared to-do list for problems that need to be tracked.

Each **ticket** represents one item someone wants to record - for example:

- “The printer on the second floor is not working”
- “Customer cannot reset their password”
- “Website checkout button is broken”

Instead of keeping these in emails or spreadsheets, they live in one organized screen where you can **add**, **view**, **update**, and **remove** tickets, and mark how far along each one is.

The name *ticket-management-backend* reflects that the project includes both the **website you see in the browser** and the **server logic** that saves your data safely. You do not need two separate apps - everything runs together.

---

## Who is it for?

This app is a good fit when you want to:

- **Demonstrate** how a modern support or task-tracking tool works
- **Learn** or teach how a web app talks to a database
- **Start small** before building a larger system (like Zendesk, Jira, or Freshdesk)

It is **not** meant to replace a full enterprise help desk out of the box. It does not send emails, assign agents automatically, or manage multiple companies. It focuses on doing one job well: **keeping a clear list of tickets that authorized people can manage.**

---

## What can you do with it?

| Action | What it means for you |
|--------|------------------------|
| **Sign in** | Prove you are allowed to use the app (with a name and a shared secret password) |
| **View tickets** | See a table of all recorded items, with pages if there are many |
| **Search** | Quickly find tickets by title, description, or status |
| **Create a ticket** | Add a new issue with a title, description, and status |
| **Edit a ticket** | Change details as work progresses |
| **Delete a ticket** | Remove a ticket when it is no longer needed (with confirmation) |
| **Sign out** | End your session so the browser no longer keeps you logged in |

---

## How it works (in plain language)

Imagine three parts working together:

```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│  Your browser   │ ──► │  The application │ ──► │  The database   │
│  (what you see) │     │  (rules & safety)│     │  (stored tickets)│
└─────────────────┘     └─────────────────┘     └─────────────────┘
```

1. **Your browser** shows the Tickets Management screen - buttons, forms, and the table. This is built with modern web tools so it feels smooth and responsive.

2. **The application** (running on the server) checks that you are allowed in, validates what you submit, and decides how to save or return data. It does not let strangers view or change tickets without signing in.

3. **The database** (MongoDB) is where tickets are actually stored. Even if you close the browser, your tickets remain until someone deletes them.

When you click **Authorize**, the server gives your browser a secure, hidden “pass” (a cookie) so you do not have to type your secret on every click. When you **log out**, that pass is cleared.

---

## Understanding tickets and statuses

Every ticket has three main pieces of information:

| Field | Description | Example |
|-------|-------------|---------|
| **Title** | A short summary so you can spot the ticket quickly | “Login page shows error 500” |
| **Description** | More detail about the problem or request | “Happens after entering email on Chrome…” |
| **Status** | Where the ticket stands in the workflow | Open, In Progress, or Closed |

### What the statuses mean

- **Open** - The ticket is new or waiting to be worked on. Nothing has been started yet (or it was reopened).

- **In Progress** - Someone is actively working on it. Use this when the issue is being investigated or fixed.

- **Closed** - The work is done, or the request was resolved or cancelled. Closed tickets stay in the list until deleted.

Statuses appear as colored labels in the table so you can scan the list at a glance.

---

## Signing in and staying secure

This app uses a simple but deliberate security model:

1. **Name** - Identifies who is signing in (for your own reference; it is stored when the session is created).

2. **Secret** - A shared password configured by whoever installed the app. The same value must be entered in the **Authorize** dialog and in the server configuration (`TOKEN_ISSUE_SECRET` in the environment file). Think of it as a team access code, not a personal password per user.

3. **Session** - After a successful sign-in, the browser keeps you logged in across page refreshes until you click **Logout** or the session expires (24 hours by default).

**Important for non-technical owners:** Anyone who knows the secret can access all tickets. For a real production deployment, you would typically add individual user accounts, roles, and stronger policies. This project is designed as a clear starting point, not a bank-grade security product.

---

## Opening the application

Once the app is running on your machine (see [setup](#setting-up-on-your-computer-for-installers) below):

| What to open | Address | Purpose |
|--------------|---------|---------|
| **Main app** | [http://localhost:8080](http://localhost:8080) | Use the ticket system here |
| **Database viewer** (optional, for admins) | [http://localhost:8082](http://localhost:8082) | Inspect raw data in MongoDB - requires the password you set as `MONGO_EXPRESS_PASSWORD` |

You should start with **localhost:8080**. That is the product your team would use day to day.

---

## Step-by-step: using the app

### First visit

1. Open **http://localhost:8080** in Chrome, Firefox, or Edge.
2. You may be taken to the ticket page and see an **Authorization** dialog - that is normal if you are not signed in yet.
3. Enter your **Name** (any display name you like).
4. Enter the **Secret** (the access code your installer gave you - the same as `TOKEN_ISSUE_SECRET` in setup).
5. Click **Authorize**.

If the secret is correct, the dialog closes and your tickets load (or you see an empty state inviting you to add the first ticket).

### Adding a ticket

1. Click **Add Ticket** (only available when you are signed in).
2. Fill in **Title** and **Description**.
3. Choose a **Status** (usually “Open” for new items).
4. Click **Create**.

### Editing or deleting

- Click the **pencil** icon on a row to edit.
- Click the **trash** icon to delete - you will be asked to confirm first.

### Signing out

Click **Logout** in the top bar when you are finished. This clears your session on this browser.

### Refreshing the page

After our recent updates, refreshing the page should **keep you signed in** as long as your session is still valid. If it expired, you will see the Authorize dialog again.

---

## Setting up on your computer (for installers)

This section is for someone comfortable running commands in a terminal (developer or IT). If you only use the app in the browser, you can skip to [Common questions](#common-questions).

### What you need first

- [Docker Desktop](https://www.docker.com/get-started) installed and running
- A copy of this project folder on your computer

### Quick start

**1. Create your configuration file**

```bash
cp .env.example .env
```

Open `.env` in a text editor and set at least these values (use your own passwords):

```env
TOKEN_ISSUE_SECRET=choose-a-strong-team-password
MONGO_EXPRESS_PASSWORD=choose-another-strong-password
VITE_API_BASE_URL=http://localhost:8080/api
MONGODB_URI=mongodb://mongo:27017
MONGODB_DATABASE=mini_ticket
DB_CONNECTION=mongodb
```

Remember `TOKEN_ISSUE_SECRET` - every user will need it in the Authorize dialog.

**2. Start the application**

```bash
docker compose up -d --build
```

**3. Finish first-time setup inside the app container**

```bash
docker exec mini-ticket-project-app composer install
docker exec mini-ticket-project-app php artisan key:generate --force
npm install && npm run build
```

**4. Open the app**

Go to [http://localhost:8080](http://localhost:8080) and sign in with your secret.

### Checking that everything is running

```bash
docker compose ps
```

You should see the **app** and **mongo** services listed as running.

### Stopping the app

```bash
docker compose down
```

---

## Common questions

**Q: Why do I need a “secret” instead of a normal username and password?**  
A: This version uses one shared team code to keep setup simple. It is fine for demos and small internal tools. A full product would give each person their own account.

**Q: Where is my data stored?**  
A: In a MongoDB database, running in Docker on your machine (or server). Tickets persist until you delete them.

**Q: Can multiple people use it at the same time?**  
A: Yes, if they all know the secret and the server is reachable. They will all see the same list of tickets.

**Q: What does “paginated” mean in the ticket list?**  
A: If there are many tickets, the app loads them in pages (10 per page) instead of dumping hundreds of rows at once. Use the controls at the bottom of the table to move between pages.

**Q: Is this the same as the audit report in the repo?**  
A: The `AUDIT_REPORT.md` file is a technical review of code quality and security. This README explains the product for people using or presenting the app. Both documents serve different audiences.

---

## When something goes wrong

| Symptom | Likely cause | What to try |
|---------|--------------|-------------|
| Blank page or errors in the browser console | Frontend not built | Run `npm install && npm run build` |
| “Unauthorized” when signing in | Wrong secret | Match the Secret field to `TOKEN_ISSUE_SECRET` in `.env` |
| Server error (500) on every action | Dependencies or permissions | Run `composer install` in the container; ensure `storage` is writable |
| Too many requests (429) | Temporary rate limit | Wait one minute and refresh; avoid rapid refresh loops |
| Infinite redirect / router warning | Old cached JavaScript | Hard refresh (`Ctrl+Shift+R`) after rebuilding the frontend |
| Docker will not start | Missing passwords in `.env` | Set both `TOKEN_ISSUE_SECRET` and `MONGO_EXPRESS_PASSWORD` |

For deeper technical issues, check the application log inside the container:

```bash
docker exec mini-ticket-project-app tail -50 storage/logs/laravel.log
```

---

## Project structure (overview)

A high-level map for readers who want context without reading code:

| Area | Role in simple terms |
|------|----------------------|
| `resources/js/views/TicketView.vue` | The main screen users interact with |
| `resources/js/stores/ticketStore.ts` | Keeps ticket list and actions in sync with the server |
| `app/Http/Controllers/` | Handles web requests (tickets, login, logout) |
| `app/Models/Ticket.php` | Defines what a ticket is in the database |
| `routes/api.php` | Lists the URLs the frontend can call |
| `docker-compose.yml` | Starts the app, database, and optional tools together |
| `.env` | Private settings (passwords, database address) - never share publicly |
| `AUDIT_REPORT.md` | Technical quality and security review |

---

## License and credits

This project is based on the [ticket-management-backend](https://github.com/detailswes/ticket-management-backend) repository and is intended as a learning and demonstration codebase.

Built with **Laravel**, **Vue 3**, **MongoDB**, and **Docker**. For framework documentation, see [Laravel](https://laravel.com/docs) and [Vue](https://vuejs.org/).

---

*If you are presenting this project to a client or class, start with [What is this project?](#what-is-this-project) and [Step-by-step: using the app](#step-by-step-using-the-app). If you are installing it locally, use [Setting up on your computer](#setting-up-on-your-computer-for-installers).*
