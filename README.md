# 💇‍♀️ Glamour Beauty Salon Website with AI Consultation

Welcome to the official repository for the **Glamour Beauty Salon** web application. This is a modern, fully responsive PHP-based website designed for luxury salons. It features dynamic database-driven services, a WhatsApp-integrated booking system, and a cutting-edge **AI Smart Mirror** that analyzes face shapes and skin diagnostics in real-time.

---

## ✨ Key Features

* **🌐 Complete Web Presence:** Structured multi-page PHP setup (`index.php`, `about.php`, `services.php`, `contact.php`).
* **🤖 AI Smart Mirror & Face Scanner (`ai-services.php`):** Uses local browser-based `face-api.js` models to detect gender/landmarks and securely feeds the matrix into a high-tier vision model for custom haircut and facial recommendation analysis.
* **💬 GlamourBeauty AI Expert Chatbot:** An automated salon consultant specialized purely in hair/skin routines, safely configured to politely refuse non-salon topics.
* **🗄️ Dynamic CMS:** Services, pricing, and content dynamically fetched and rendered directly via a MySQL database backend.
* **📱 WhatsApp Booking Integration:** Custom form validations with seamless workflow redirection to the salon's booking desk via WhatsApp.
* **🔒 Secure Secret Architecture:** Decoupled architecture using environment variables (`.env`) ensuring zero API keys leak to public repositories.

---

## 🛠️ Tech Stack

* **Backend:** PHP 8.x
* **Database:** MySQL / MariaDB
* **Frontend:** HTML5, CSS3 (Custom Styles), JavaScript (ES6)
* **AI Components:** `face-api.js` (Local Models) & Groq Cloud API Engine (`llama-3.2-11b-vision-preview` / `llama-3.3-70b-versatile`)
* **Environment:** Apache Server (XAMPP / WAMP)

---

## 📂 Project Structure Guide

```text
salon-website/
├── css/
│   └── style.css            # Global responsive salon styling
├── js/
│   └── script.js           # Client-side validation & mobile menus
├── models/                  # Pre-trained face-api.js local weights
├── includes/
│   ├── header.php          # Reusable structural navigation
│   ├── footer.php          # Reusable footer layouts
│   ├── db_connection.php   # MySQLi active database stream instance
│   ├── config.php          # Global constants & WhatsApp properties
│   └── ai-process.php      # Central AI routing node (Vision & Chat)
├── .env                    # Local environmental secrets (Ignored by Git)
├── .gitignore              # Git tracking ruleset
├── ai-services.php         # Smart AI Live Portal
└── index.php               # Salon Main Landing Platform
