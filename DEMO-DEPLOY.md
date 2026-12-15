# CodeAcademy Indonesia demo deployment

This is a separate, demo-only copy. The original project is unchanged.

## What is disabled

- Server-side PHP, Python, TypeScript, SQL, Bash, and Dart execution is disabled. HTML/CSS/JavaScript remain available in the browser preview.
- Registration auto-verifies demo accounts because the free hosting plan does not provide outbound SMTP.
- Payment processing and real email delivery are not configured.
- The default seeder creates sample courses and plans, but does not create usable administrator or student logins. Its instructor account has a random password that is not published.
- Uploaded files and generated certificates are temporary on the free service filesystem and may disappear after restarts or redeploys. Use only demo data.

## Publish using Render

The Render Blueprint creates a web service and PostgreSQL database in Singapore. It does not create them until you connect the repository and confirm the Blueprint in your own Render account.

1. Create a **new private GitHub repository** for this demo. Keep it separate from the original application repository.
2. In PowerShell:

   ```powershell
   Set-Location 'C:\xampp\htdocs\codeacademy-indonesia-demo'
   git init -b main
   git add .
   git status --short
   git check-ignore -v .env
   git commit -m "Prepare safe CodeAcademy demo"
   git remote add origin https://github.com/<your-username>/<your-demo-repository>.git
   git push -u origin main
   ```

   Confirm `.env` is not listed by `git status` before committing. Do not add credentials or local database files.
3. In Render, choose **New → Blueprint**, connect the private demo repository, and confirm the resources from `render.yaml`.
4. Wait for the first deployment to finish. Render will display the public `onrender.com` URL for the web service. Open it and allow up to a minute for the first request after an idle period.

Render Free services sleep after 15 minutes without traffic. The free PostgreSQL database expires after 30 days and is later deleted unless upgraded. Uploaded files are not persistent. This is a temporary demo only, not production hosting. Review Render's current billing and free-plan terms before confirming resource creation.

The Blueprint generates `APP_KEY` and connects the service to PostgreSQL. Never put `.env` or database credentials in GitHub. No repository has been pushed and no hosting resources have been created by this setup.
