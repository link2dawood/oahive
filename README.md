# 🛠️ Contextual Campaign Manager

A Laravel-based web application that allows Amazon sellers and marketers to manage contextual campaigns, track keywords, and embed advanced tracking scripts for ASIN-based product URLs.

---

## 📦 Features

### 🎯 Campaign Management
- Create, edit, and delete contextual campaigns.
- Associate campaigns with ASINs and Amazon marketplaces (e.g. `amazon.com`, `amazon.co.uk`, etc.).
- Manage Super URLs for campaign redirection and tracking.

### 🔍 Keyword Tagging
- Interactive tag-style keyword input field.
- Press `Enter` or `Comma` to add a keyword.
- Click `×` to remove a keyword dynamically.
- Stores keywords in a hidden field for clean form submission.

### 🧠 Marketplace Selection
- Supports multiple marketplaces:
  - 🇺🇸 United States (`.com`)
  - 🇬🇧 United Kingdom (`.co.uk`)
  - 🇨🇦 Canada (`.ca`)
  - 🇮🇳 India (`.co.in`)
  - 🇯🇵 Japan (`.co.jp`)
  - 🇩🇪 Germany, 🇫🇷 France, 🇪🇸 Spain, 🇧🇷 Brazil, and more.

### 📈 Tracking Code Injection
- Optional `<head>` and `<body>` tracking code fields.
- Supports embedding Google Analytics, Meta Pixel, etc.
- Perfect for tracking campaign performance and retargeting.

### 🔒 Secure & Modern Stack
- Laravel 8+ (MVC Framework)
- Blade templates
- Bootstrap 4.6 UI
- jQuery 3.6+ for dynamic behavior
- CSRF protection
- Validation feedback for ASIN format, URL structure, and empty keyword input

---

## 🖼️ Screenshots

> _Add some screenshots of the keyword tagging, campaign form, and tracking fields here_

---

## 🚀 Getting Started

### 1. Clone the repo
```bash
git clone git@github.com:link2dawood/oahive.git
cd oahive
