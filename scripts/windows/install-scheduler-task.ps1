$ErrorActionPreference = "Stop"
$AppPath = Split-Path -Parent (Split-Path -Parent $PSScriptRoot)
$PhpPath = "C:\xampp\php\php.exe"
$Action = New-ScheduledTaskAction -Execute $PhpPath -Argument "artisan schedule:run" -WorkingDirectory $AppPath
$Trigger = New-ScheduledTaskTrigger -Once -At (Get-Date).Date -RepetitionInterval (New-TimeSpan -Minutes 1)
Register-ScheduledTask -TaskName "BigFox Laravel Scheduler" -Action $Action -Trigger $Trigger -Description "Runs BigFox Laravel scheduler every minute" -Force
