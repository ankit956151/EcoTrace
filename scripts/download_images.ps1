$images = @{
    'batteries.jpg' = 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=900&auto=format&fit=crop&q=80';
    'ewaste-recycling.jpg' = 'https://images.unsplash.com/photo-1605600659873-d808a13e4d2a?w=900&auto=format&fit=crop&q=80'
}

$destDir = "public/images/ewaste"

foreach ($entry in $images.GetEnumerator()) {
    $dest = Join-Path $destDir $entry.Key
    Write-Host "Downloading $($entry.Key) ..."
    try {
        Invoke-WebRequest -Uri $entry.Value -OutFile $dest -UserAgent "Mozilla/5.0 (Windows NT 10.0; Win64; x64)" -TimeoutSec 30
        $size = (Get-Item $dest).Length
        Write-Host "Success: $($entry.Key) ($size bytes)"
    } catch {
        Write-Warning "Failed $($entry.Key): $_"
    }
}
