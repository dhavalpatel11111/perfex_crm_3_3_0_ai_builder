# AI Builder for Perfex CRM

AI Builder is a professional, production-grade module that transforms your Perfex CRM into a coding powerhouse. It creates specialized AI Agents for every installed module, allowing you to automate development, fix bugs, and build features directly from your dashboard.

## 🚀 Key Features

### 1. Module-Specific Agents
*   **Automatic Sync:** Automatically detects all installed modules and creates a dedicated AI "Expert" for each one.
*   **Individual Logic:** Each agent has its own system prompt, model selection, and memory.

### 2. The "Eyes" (Context Injection & RAG)
*   **Live Context:** The AI can "see" your module's actual file structure and read the code inside your controllers, models, and views.
*   **Surgical RAG:** Uses "Surgical Search" to only send relevant code snippets to the AI, preventing timeouts and keeping responses lightning-fast.
*   **Database Vision:** AI can see your database schema (tables and columns) to suggest accurate queries and migrations.

### 3. Professional Coding Workflow
*   **Mission Documents:** Upload `.txt` files containing complex tasks. The AI indexes these and builds according to your specific documentation.
*   **Plan -> Approve -> Execute:** For complex tasks, the AI provides a **PLAN** first. You review the plan before any code is written.
*   **Review Modal:** All suggested code is shown in a dark-mode, syntax-highlighted editor for your approval.

### 4. Safety & Security
*   **Minute-by-Minute Backups:** Every time the AI updates a file, a backup is created in the `backups/` folder of that module. You never lose code.
*   **Directory Locking:** The AI is strictly forbidden from modifying any files outside of its assigned module folder.
*   **One-Click Migrations:** If the AI creates a database migration, you can run it directly from the chat UI with a single click.

### 5. Multi-Provider Support
*   **Ollama:** Run locally for 100% privacy and zero cost.
*   **OpenAI:** Use GPT-4o or GPT-4o-mini for high-intelligence coding.
*   **Claude:** Use Claude 3.5 Sonnet for massive context windows and expert-level development.

---

## 🛠 How to Use

### 1. Initial Setup
1.  Go to **Setup -> AI Builder**.
2.  Configure your **Global AI Settings** (Enter your OpenAI/Claude key or set your Ollama URL).
3.  Adjust your **Scanning Rules** (Set Max File Size and folders to ignore).
4.  Click **Sync Agents Now** to create agents for all your modules.

### 2. Starting a Development Task
1.  Select a module from the sidebar.
2.  **Optional:** Upload a `.txt` file with your project requirements using the paperclip icon.
3.  Ask the AI to perform a task (e.g., "Create a new CRUD for managing project expenses").
4.  **Review the Plan:** Read the AI's suggested approach in the chat.
5.  **Review the Code:** Click the green **"Review Changes"** button.
6.  **Apply:** Click **"Apply Changes & Backup"** to save the files to your server.

### 3. Managing your Agents
*   **Clear Chat:** Use the "Manage" menu to wipe history and start a fresh conversation.
*   **Clear Knowledge:** Remove old mission documents to reset the agent's task-specific memory.
*   **Configuration:** Fine-tune the "System Prompt" to change how the agent behaves.

---

## 🔒 Security Policy
*   AI Builder **never** sends your core Perfex configuration or `.env` files to the AI.
*   It only reads files within the specific module you are chatting with.
*   All file writing requires explicit Admin approval through the Review Modal.

---
**Version:** 1.0.0  
**Requirement:** Perfex CRM v3.3.0+
