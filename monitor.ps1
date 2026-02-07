# --- CONFIGURATION ---
$Config = @{
    FilePath = "C:\Users\YOUR_USER\AppData\Roaming\TinyPedal\driver.stats"
    ApiUrl   = "https://YOUR_DOMAIN/tinypedalstats/tinypedalapi.php"
    Username = "YOUR_USERNAME"
    Password = 'YOUR_PASSWORD'
    Cooldown = 5 # Seconds to wait between uploads
}

$FileDir  = Split-Path $Config.FilePath
$FileName = Split-Path $Config.FilePath -Leaf

# Variable to track the last successful run (Stored in the script scope)
$Global:LastUploadTime = [DateTime]::MinValue

Clear-Host
Write-Host "--- MONITOR ACTIVE WITH COOLDOWN ---" -ForegroundColor Cyan
Write-Host "Target: $($Config.FilePath)"
Write-Host "Cooldown: $($Config.Cooldown) seconds"

# --- WATCHER SETUP ---
$Watcher = New-Object System.IO.FileSystemWatcher
$Watcher.Path = $FileDir
$Watcher.Filter = $FileName
$Watcher.EnableRaisingEvents = $true

$Action = {
    try {
        $Cfg = $Event.MessageData
        $Path = $Event.SourceEventArgs.FullPath
        $Now = Get-Date

        # --- COOLDOWN CHECK ---
        # We calculate the difference between 'Now' and the 'LastUploadTime'
        $TimeSinceLast = ($Now - $Global:LastUploadTime).TotalSeconds

        if ($TimeSinceLast -lt $Cfg.Cooldown) {
            # Silently skip if we are still in the cooldown period
            return
        }

        Write-Host "`n[$(Get-Date -Format 'HH:mm:ss')] !!! EVENT DETECTED !!!" -ForegroundColor Yellow
        
        # --- INTERNAL LOCK CHECK ---
        $Retries = 0
        $IsLocked = $true
        while ($IsLocked -and ($Retries -lt 5)) {
            try {
                $FileStream = [System.IO.File]::Open($Path, 'Open', 'Read', 'ReadWrite')
                $FileStream.Close()
                $IsLocked = $false
            } catch {
                Write-Host "  [Wait] File locked... ($($Retries + 1)/5)" -ForegroundColor DarkYellow
                Start-Sleep -Seconds 1
                $Retries++
            }
        }

        if ($IsLocked) { return }

        # --- UPLOAD LOGIC ---
        Write-Host "  [Action] Reading & Sending..." -ForegroundColor Cyan
        $FileContent = Get-Content -Path $Path -Raw
        
        if ([string]::IsNullOrWhiteSpace($FileContent)) { return }

        # URL Encoding for the password
        Add-Type -AssemblyName System.Web
        $EscapedPass = [System.Web.HttpUtility]::UrlEncode($Cfg.Password)
        $FullUrl = "$($Cfg.ApiUrl)?username=$($Cfg.Username)&password=$EscapedPass"

        $Response = Invoke-RestMethod -Uri $FullUrl -Method Post -Body $FileContent -ContentType "application/json"
        
        Write-Host "  [Success] Server Response: $($Response.message)" -ForegroundColor Green
        
        # UPDATE THE COOLDOWN TIMER
        $Global:LastUploadTime = Get-Date

    } catch {
        Write-Host "  [FATAL ERROR IN ACTION]: $($_.Exception.Message)" -ForegroundColor Red
    }
}

# --- CLEANUP & START ---
$EventID = "TinyPedalWatcher"
Get-EventSubscriber -SourceIdentifier $EventID -ErrorAction SilentlyContinue | Unregister-Event
Register-ObjectEvent $Watcher "Changed" -SourceIdentifier $EventID -Action $Action -MessageData $Config

# Heartbeat loop
while ($true) {
    $Timestamp = Get-Date -Format "HH:mm:ss"
    Write-Host "`r[System] Heartbeat: $Timestamp" -NoNewline -ForegroundColor DarkGray
    Start-Sleep -Seconds 2
}