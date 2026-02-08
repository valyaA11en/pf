Start-Sleep -Seconds 2
$uri = 'http://localhost/api/login'
$body = @{
    email = 'ivan.petrov@school.ru'
    password = 'password123'
} | ConvertTo-Json

$response = Invoke-WebRequest -Uri $uri -Method POST -ContentType 'application/json' -Body $body
$response | Select-Object StatusCode
$response.Content | ConvertFrom-Json | ConvertTo-Json -Depth 10
