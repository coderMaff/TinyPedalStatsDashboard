# 🏁 TinyPedal Stats Dashboard

A lightweight, automated telemetry dashboard for sim-racing. It monitors your local `driver.stats` file and instantly uploads data to a web-based dashboard.

## 🛠 Features
- **Real-time Monitoring**: PowerShell script watches for file changes.
- **Auto-Upload**: Bypasses file locks to send data to your server via REST API.
- **Modern Dashboard**: Responsive, dark-mode grid layout with PB and win tracking.
- **Smart Cooldown**: 5-second buffer to prevent API spam.

## 📂 Project Structure
- `index.php` - The public dashboard (modern grid view).
- `tinypedalapi.php` - The REST endpoint that handles incoming data.
- `config.php` - (Private) Stores your username and hashed password.
- `monitor.ps1` - PowerShell script for your local PC.

### 🚀 Setup Instructions

#### 1. Web Server Setup
1. Upload `index.php`, `tinypedalapi.php`, and `gethash.php` to your server.
2. In your browser, go to: 
   `https://yourdomain.com/gethash.php?u=YOUR_USER&p=YOUR_PASS`
3. Copy the generated block of code.
4. Create a new file on your server named `config.php` and paste the code into it.
5. **CRITICAL**: Delete `gethash.php` from your server immediately.

#### 2. Local PC Setup
1. Open `monitor.ps1` in a text editor.
2. Enter the **same** username and password you used in Step 2 of web server setup above.
3. Update the `$Config` section with your:
   - File path to `driver.stats` i.e. "C:\Users\YOUR_USER\AppData\Roaming\TinyPedal\driver.stats
   - API URL (`https://yourdomain.com/tinypedalapi.php`).
4. Right-click `monitor.ps1` and select **Run with PowerShell**.

## 📊 Dashboard Usage
- Open `index.php` in any browser.
- The page **auto-refreshes every 10 seconds**.
- Data is grouped by **Track** and sub-categorized by **Car Class**.

## 🛡 Security
- Passwords are sent over HTTPS and verified using `password_hash`.

## Debug
- If you have problems with the API accepting your credentials then uncomment file_put_contents in tinypedalapi.php
// file_put_contents($logFile, print_r($debugData, true), FILE_APPEND);
by removing the two proceeding // marks, this will log to debug.txt but make sure you put them back when finished and remove debug.txt

## This documentation written by AI, like most devs documentation can be an afterthought, other than it's slightly bombastic approach it hasn't done too badly.