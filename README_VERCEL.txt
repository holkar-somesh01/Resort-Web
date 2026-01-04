HOW TO DEPLOY TO VERCEL (PHP PROJECT)
=======================================

IMPORTANT LIMITATION:
Vercel is "Read-Only". This means users CANNOT upload new recipes with images.
The images will appear to upload but will vanish immediately.
Only the text data (saved in the database) will persist.

STEP 1: GET A REMOTE DATABASE (REQUIRED)
----------------------------------------
Since Vercel does not host databases, you need a free remote MySQL database.
1. Go to **Aiven.io** or **TiDB Cloud** (free tiers available).
2. Create a "MySQL" service.
3. Get your connection details:
   - Host (e.g., mysql-project.aivencloud.com)
   - Port (e.g., 20999)
   - User
   - Password
   - Database Name
4. Use a tool like **HeidiSQL** or **DBeaver** on your computer to connect to this remote database.
5. Run your `setup_database.sql` file there to create tables.

STEP 2: PREPARE VERCEL
----------------------
1. Go to [vercel.com](https://vercel.com/) and Sign Up / Login.
2. Install Vercel CLI on your computer (if you don't have it):
   `npm install -g vercel`
   OR just upload your project to **GitHub**.

STEP 3: DEPLOY
--------------
**Option A: Using GitHub (Easiest)**
1. Upload your project folder to a GitHub Repository.
2. Go to Vercel Dashboard -> "Add New Project".
3. Select your GitHub Repo.
4. **CRITICAL STEP**: In the "Environment Variables" section, add:
   - `DB_HOST` = (Your remote database host)
   - `DB_USER` = (Your remote database user)
   - `DB_PASS` = (Your remote database password)
   - `DB_NAME` = (Your remote database name)
5. Click "Deploy".

**Option B: Using Command Line**
1. Open terminal in project folder.
2. Run: `vercel`
3. Follow the prompts (Login, Link to existing project? No).
4. Go to the dashboard URL provided to set Environment Variables.

Your site will be live!
Remember: "Add Recipe" images will break. Just use it for viewing recipes.
