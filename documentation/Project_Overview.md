# Dalili - Project Documentation

## 1. Project Overview

**Dalili** (meaning "My Guide" in Arabic) is a Smart Tourism Platform designed to help users explore destinations in Jordan. It acts as an intelligent guide, providing interactive maps, AI-powered chat recommendations through a virtual assistant called **Abu Mahmoud**, and an engaging user experience available in both Arabic and English.

The application is divided into two clear parts:

- **Frontend** (What the user sees and interacts with)
- **Backend** (The server that processes requests and manages data)

---

## 2. The Frontend (User Interface)

The frontend is built using simple, universal web technologies without relying on complex frameworks (like React or Angular). As a result, it is extremely fast and easy to maintain.

- **HTML & CSS**: Used to structure and design the pages (e.g., `index.html`, `map.html`, `login.html`). We use modern styling features to make the application beautiful, responsive (mobile-friendly), and dynamic.
- **Vanilla JavaScript (`JS`)**: Used to add life to the application. JavaScript handles:
  - Switching between Arabic and English (`i18n.js`).
  - Talking to the backend server to fetch data, like retrieving a list of places and showing them on the screen dynamically (`app.js`, `main.js`).
  - Handling advanced user interactions, such as draggable interactive maps for location picking, and a custom-built global image viewer that supports mouse-wheel zoom and drag-to-pan exploring directly on the page.
  - Intercepting file uploads (like submitting multiple photos in reviews) and sending them smoothly in the background.

The frontend sends requests to the backend API to ask for data, and then seamlessly builds the visual page based on the data it receives.

---

## 3. The Backend (Server-side & API)

The backend is written in **Vanilla PHP** (pure PHP, without any framework). Its main responsibility is to securely talk to the database, process logic, and answer the frontend's questions (called "API requests"). All requests are routed through `router.php` at the project root.

- **Folder Structure**: Inside the `backend/api/` folder, you will find files designed to handle specific tasks. For example:
  - `auth.php`: Handles user registration, logging in, and secure sessions.
  - `places.php` & `admin.php`: Connects to the database to find, create, or update tourism destinations, as well as handle administrative tasks such as processing local network file uploads for place photos.
  - `reviews.php` & `favorites.php`: Allows users to save favorite places or write comments, submit star ratings, and upload multiple image attachments into the local storage backend securely.
  - `chat.php`: Receives a message from the user, sends it to the **Groq AI API** (`https://api.groq.com/openai/v1/chat/completions`), and returns Abu Mahmoud's response. The AI model used is `llama-3.1-8b-instant` by default, configurable via `GROQ_MODEL` in `.env`.
  - `preferences.php`: Saves and loads per-user preferences such as language.
  - `session.php`: Returns the current logged-in user's data to the frontend.
  - `hotels.php`: Fetches nearby hotel data.
- **Configuration (`config.php`)**: Reads database credentials, the Google Maps API key, and the Groq API key from the local `.env` file or system environment variables.
- **Database Connection (`db.php`)**: This file securely dials into the PostgreSQL database and executes statements to insert, update, or read data.

---

## 4. The Database (Where Data Lives)

The project relies on a robust **PostgreSQL** database to securely store all information. Think of it as a series of connected spreadsheets.

Here are the main forms of storage (called "Tables") within our database:

1. **`users`**
   - **Purpose**: Stores information about registered visitors.
   - **Key Information**: User ID, name, email address, their securely encrypted password, their role (regular user or administrator), and customized user preferences (saved as a flexible format called JSON).

2. **`places`**
   - **Purpose**: Stores the details of every tourist destination.
   - **Key Information**: Place ID, name (in both Arabic and English), category, interactive map coordinates, textual descriptions, and image galleries (stored as a modern JSON array referencing locally hosted files).

3. **`favorites`**
   - **Purpose**: Acts as a bridge between users and places.
   - **Key Information**: Remembers which user liked which place, so users can easily find their saved destinations later.

4. **`reviews`**
   - **Purpose**: Stores the feedback users leave on destinations.
   - **Key Information**: Links a user to a place and saves their rating (from 1 to 5 stars), written comment, and multiple images (also saved securely as a JSON array of file paths).

---

## 5. AI Integration (Abu Mahmoud)

The virtual assistant **Abu Mahmoud** is powered by **Groq Cloud** using the **Llama 3.1 8B Instant** model (free tier).

- The frontend sends the user's message to `api/chat.php`.
- `chat.php` builds an OpenAI-compatible request and forwards it to Groq's API endpoint.
- Groq returns the AI response, which the frontend displays in the chat widget.
- The assistant is instructed to act as a Jordan tourism guide, respond in the same language as the user (Arabic or English), and stay focused on tourism topics.
- The API key is stored in `.env` under `GROQ_API_KEY` and is never committed to version control.

---

## 6. How It All Connects (Summary)

When a tourist visits the website (Frontend), the page uses JavaScript to ask the PHP server (Backend) for the latest tourist sites. The PHP server securely checks the PostgreSQL database, retrieves the list of places, and passes it back to JavaScript. JavaScript then visually draws these places on the screen within milliseconds.

If the user opens the chat, JavaScript sends the message to the PHP backend, which forwards it to Groq's AI API and returns Abu Mahmoud's response to the chat widget.

This lightweight architecture ensures high performance, full transparency of the inner workings, and an excellent foundation for future expansion.
