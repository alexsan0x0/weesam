# How to Run Dalili on Windows

Follow this guide exactly. Do not skip steps.

## What you need

- **Windows computer**
- **PowerShell**
- **PHP**
- **Groq API key**
- **The project folder**

The project folder is the folder that contains:

```text
router.php
```

For this computer, the project folder is:

```text
C:\Users\alexsan0x\Downloads\weesam
```

## 1. Open PowerShell in the project folder

Open PowerShell and run:

```powershell
Set-Location "C:\Users\alexsan0x\Downloads\weesam"
```

Check that you are in the correct folder:

```powershell
dir router.php
```

If you see `router.php`, you are in the correct place.

## 2. Check if PHP is installed

Run:

```powershell
php -v
```

If you see a PHP version, continue to step 4.

If PowerShell says `php is not recognized`, continue to step 3.

## 3. Install PHP

1. Open this link:
   [https://windows.php.net/download](https://windows.php.net/download)
2. Download the latest **x64 Thread Safe ZIP**.
3. Extract the ZIP file.
4. Put the extracted PHP folder somewhere simple, for example:

```text
C:\php
```

1. Add `C:\php` to Windows PATH:
   - Open Start Menu.
   - Search `Environment Variables`.
   - Open **Edit the system environment variables**.
   - Click **Environment Variables**.
   - Under user variables, click `Path`.
   - Click **Edit**.
   - Click **New**.
   - Add:

```text
C:\php
```

1. Click **OK** on all windows.
1. Close PowerShell.
1. Open PowerShell again.
1. Run:

```powershell
php -v
```

If you see a PHP version, PHP is installed.

## 4. Enable required PHP extensions

Copy and paste this entire command into PowerShell:

```powershell
$php = (Get-Command php).Source; $dir = Split-Path $php; $ini = Join-Path $dir "php.ini"; if (!(Test-Path $ini)) { Copy-Item (Join-Path $dir "php.ini-development") $ini }; (Get-Content $ini) -replace '^\s*;\s*extension_dir\s*=\s*"ext"', 'extension_dir = "ext"' -replace '^\s*;\s*extension\s*=\s*curl', 'extension=curl' -replace '^\s*;\s*extension\s*=\s*pdo_pgsql', 'extension=pdo_pgsql' -replace '^\s*;\s*extension\s*=\s*pgsql', 'extension=pgsql' | Set-Content $ini; php -m | findstr /I "curl pdo_pgsql pgsql"
```

You should see:

```text
curl
pdo_pgsql
pgsql
```

These are required:

- **curl**: needed for Abu Mahmoud AI chat.
- **pdo_pgsql**: needed for database login/register.
- **pgsql**: needed for PostgreSQL support.

## 5. Create a Groq API key

1. Open:
   [https://console.groq.com/keys](https://console.groq.com/keys)
2. Sign in or create a Groq account.
3. Create an API key.
4. Copy the key.

The key usually starts with:

```text
gsk_
```

## 6. Put the Groq key in `.env`

Open `.env` in the project folder.

It should look like this:

```env
GROQ_API_KEY=PASTE_YOUR_GROQ_KEY_HERE
GROQ_MODEL=llama-3.1-8b-instant
```

Replace `PASTE_YOUR_GROQ_KEY_HERE` with your real Groq key.

Do not add spaces around `=`.

Correct:

```env
GROQ_API_KEY=gsk_your_key_here
```

Wrong:

```env
GROQ_API_KEY = gsk_your_key_here
```

## 7. Download the SSL certificate file

Copy and paste this command in PowerShell from the project folder:

```powershell
Invoke-WebRequest -Uri "https://curl.se/ca/cacert.pem" -OutFile ".\cacert.pem"
```

This file fixes this AI error:

```text
unable to get local issuer certificate
```

## 8. Start the website

Make sure PowerShell is inside the project folder:

```powershell
Set-Location "C:\Users\alexsan0x\Downloads\weesam"
```

Start the website:

```powershell
php -S localhost:8080 router.php
```

Do not close this PowerShell window.

If it worked, you will see something like:

```text
PHP Development Server (http://localhost:8080) started
```

## 9. Open the website

Open your browser and go to:

[http://localhost:8080](http://localhost:8080)

Do not open the HTML files directly.

Wrong:

```text
frontend/login.html
```

Correct:

```text
http://localhost:8080
```

## 10. Stop the website

Go to the PowerShell window running the server and press:

```text
Ctrl + C
```

## Fast start checklist

Every time you want to run the project:

```powershell
Set-Location "C:\Users\alexsan0x\Downloads\weesam"
php -S localhost:8080 router.php
```

Then open:

```text
http://localhost:8080
```

## Common problems

- **Problem: `php is not recognized`**
  - PHP is not installed or not added to PATH.
  - Fix step 3.

- **Problem: login says connection/database error**
  - PHP PostgreSQL extensions are not enabled.
  - Fix step 4.

- **Problem: Abu Mahmoud says `Groq API key is not configured`**
  - `.env` does not have a Groq key.
  - Fix step 6.

- **Problem: Abu Mahmoud says `unable to get local issuer certificate`**
  - Missing `cacert.pem`.
  - Fix step 7.

- **Problem: Abu Mahmoud says `Groq API error`**
  - The Groq key may be wrong, disabled, or out of limits.
  - Create a new key from [https://console.groq.com/keys](https://console.groq.com/keys).

- **Problem: browser shows old errors after fixing files**
  - Hard refresh the browser:

```text
Ctrl + F5
```

- **Problem: port 8080 is already used**
  - Stop the old server with `Ctrl + C`.
  - Or run on another port:

```powershell
php -S localhost:8081 router.php
```

Then open:

```text
http://localhost:8081
```
