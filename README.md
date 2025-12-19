# runcloud_wordpress

# WordPress Headless Voting Backend  
## Post Voting System Plugin

This plugin is a custom **WordPress headless backend** used by a Laravel frontend application.  
WordPress manages **content, vote aggregation, REST APIs, caching, and admin reporting**, while Laravel handles **authentication and per-user voting logic**.

---

## 🧩 Architecture Overview

### WordPress (Backend API)
- Manages posts and content
- Stores aggregated vote counts
- Exposes custom REST API endpoints
- Implements object caching for performance
- Provides an admin dashboard for vote statistics

### Laravel (Frontend)
- Handles authentication and users
- Enforces three-state voting logic
- Communicates securely with WordPress APIs

This design follows **headless CMS best practices**.

---

## 🚀 Features

- Custom upvote / downvote system
- Persistent vote storage using post meta
- Secure REST API for voting
- Cached REST API responses
- Admin dashboard with sortable vote statistics
- API-key secured server-to-server communication
- Compatible with Laravel frontend

---

## 🛠️ Requirements

- WordPress **6.x+**
- PHP **8.0+**
- MySQL / MariaDB
- REST API enabled (default)

---


