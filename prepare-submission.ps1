# PowerShell script to prepare TSA submission ZIP file
# This script removes unnecessary files and creates a clean ZIP for submission

Write-Host "Preparing TSA Submission Package..." -ForegroundColor Green
Write-Host ""

# Get the project root directory
$projectRoot = Get-Location
$projectName = Split-Path -Leaf $projectRoot

# Remove node_modules if it exists
Write-Host "Cleaning up node_modules..." -ForegroundColor Yellow
if (Test-Path "frontend\node_modules") {
    Remove-Item -Recurse -Force "frontend\node_modules" -ErrorAction SilentlyContinue
    Write-Host "✓ Removed frontend/node_modules" -ForegroundColor Green
}

# Remove dist/build folders
Write-Host "Cleaning up build outputs..." -ForegroundColor Yellow
if (Test-Path "frontend\dist") {
    Remove-Item -Recurse -Force "frontend\dist" -ErrorAction SilentlyContinue
    Write-Host "✓ Removed frontend/dist" -ForegroundColor Green
}

# Remove IDE files
Write-Host "Cleaning up IDE files..." -ForegroundColor Yellow
if (Test-Path ".vscode") {
    Remove-Item -Recurse -Force ".vscode" -ErrorAction SilentlyContinue
    Write-Host "✓ Removed .vscode" -ForegroundColor Green
}
if (Test-Path ".idea") {
    Remove-Item -Recurse -Force ".idea" -ErrorAction SilentlyContinue
    Write-Host "✓ Removed .idea" -ForegroundColor Green
}

# Remove internal documentation (not needed for submission)
Write-Host "Cleaning up internal docs..." -ForegroundColor Yellow
if (Test-Path "DOCKER_DATA_CHECK.md") {
    Remove-Item -Force "DOCKER_DATA_CHECK.md" -ErrorAction SilentlyContinue
    Write-Host "✓ Removed DOCKER_DATA_CHECK.md" -ForegroundColor Green
}

# Create ZIP file
Write-Host ""
Write-Host "Creating ZIP file..." -ForegroundColor Yellow

$zipFileName = "$projectName-submission.zip"
$zipPath = Join-Path $projectRoot "..\$zipFileName"

# Remove existing ZIP if it exists
if (Test-Path $zipPath) {
    Remove-Item -Force $zipPath
    Write-Host "✓ Removed existing ZIP file" -ForegroundColor Green
}

# Files and folders to include
$includeItems = @(
    "frontend\src",
    "frontend\public",
    "frontend\Dockerfile",
    "frontend\index.html",
    "frontend\package.json",
    "frontend\vite.config.js",
    "frontend\tailwind.config.js",
    "frontend\postcss.config.js",
    "backend",
    "database",
    "docker-compose.yml",
    ".gitignore",
    "README.md"
)

# Create temporary directory for ZIP contents
$tempDir = Join-Path $env:TEMP "tsa-submission-$(Get-Random)"
New-Item -ItemType Directory -Path $tempDir -Force | Out-Null

Write-Host "Copying files to temporary directory..." -ForegroundColor Yellow

foreach ($item in $includeItems) {
    $sourcePath = Join-Path $projectRoot $item
    $destPath = Join-Path $tempDir $item
    
    if (Test-Path $sourcePath) {
        $destParent = Split-Path $destPath -Parent
        if (-not (Test-Path $destParent)) {
            New-Item -ItemType Directory -Path $destParent -Force | Out-Null
        }
        Copy-Item -Path $sourcePath -Destination $destPath -Recurse -Force
        Write-Host "  ✓ Copied $item" -ForegroundColor Gray
    } else {
        Write-Host "  ⚠ Skipped $item (not found)" -ForegroundColor Yellow
    }
}

# Create ZIP from temp directory
Write-Host ""
Write-Host "Compressing files..." -ForegroundColor Yellow
Compress-Archive -Path "$tempDir\*" -DestinationPath $zipPath -Force

# Clean up temp directory
Remove-Item -Recurse -Force $tempDir

Write-Host ""
Write-Host "✓ Submission package created successfully!" -ForegroundColor Green
Write-Host ""
Write-Host "ZIP File Location: $zipPath" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "1. Verify the ZIP file contains all necessary files" -ForegroundColor White
Write-Host "2. Create a YouTube video walkthrough" -ForegroundColor White
Write-Host "3. Submit the ZIP file and YouTube link" -ForegroundColor White
Write-Host ""
Write-Host "Files included:" -ForegroundColor Yellow
Get-ChildItem -Path $zipPath | ForEach-Object {
    $sizeMB = [math]::Round($_.Length / 1MB, 2)
    Write-Host "  - $($_.Name) ($sizeMB MB)" -ForegroundColor White
}

