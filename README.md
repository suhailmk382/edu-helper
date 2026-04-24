# EduHelper - AI-Powered Educational Tutor

EduHelper is a modern, responsive web application built with **Laravel** and **LarAgent**. It serves as an intelligent tutor for students, specializing in three key educational topics: **Solar System**, **Fractions**, and the **Water Cycle**.

## 🚀 Features

- **Personalized Learning**: Chat with an AI agent tailored for school students.
- **Topic Constraints**: Strict adherence to specific educational topics to keep students focused.
- **Modern UI**: A clean, minimalist chat interface built with Tailwind CSS.
- **Session History**: Remembers the conversation context within a single session.
- **Multi-Provider Support**: Easily switch between **Groq** (default), **Google Gemini**, and **OpenAI**.

## 🛠️ Tech Stack

- **Framework**: Laravel 12.x
- **AI Engine**: [LarAgent](https://github.com/maestroerror/laragent)
- **Frontend**: Tailwind CSS
- **API Support**: Groq (Llama 3.3), Google Gemini, OpenAI.

## 📦 Installation

To get EduHelper running locally, follow these steps:

### 1. Clone the repository
```bash
git clone https://github.com/suhailmk382/edu-helper
cd EduHelper
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
Copy the example environment file and generate an application key:
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure API Keys
Open your `.env` file and add your preferred AI provider key:

**For Groq (Recommended):**
```env
GROQ_API_KEY=your_groq_api_key_here
```

**For Google Gemini:**
```env
GEMINI_API_KEY=your_gemini_api_key_here
```

### 5. Compile Assets & Start Server
```bash
npm run dev
php artisan serve
```

## 📖 Usage

Access the chat interface by navigating to:
`http://localhost:8000/`

### Conversation Rules
- **Topics**: The agent only answers questions about the Solar System, Fractions, and the Water Cycle.
- **Tone**: Professional, encouraging, and student-friendly.
- **Limitations**: Responses are kept concise (max 60 words).

## 🗂️ Project Structure

- `app/AiAgents/EduHelperAgent.php`: Contains the AI logic and instructions.
- `app/Http/Controllers/EduHelperController.php`: Manages the chat flow and AJAX requests.
- `resources/views/chat.blade.php`: The frontend interface.
- `config/laragent.php`: Global configuration for AI providers and drivers.

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
