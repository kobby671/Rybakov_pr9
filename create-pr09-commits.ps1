$ErrorActionPreference = 'Stop'
if (-not (Test-Path .git)) { git init; git branch -M main }
$groups = @(
 @{ Message='feat: add cart product dataset repository'; Paths=@('data/dataset','src/Repository/CartProductRepository.php') },
 @{ Message='feat: implement session cart service'; Paths=@('src/Service/CartService.php') },
 @{ Message='feat: add cart controller and post routes'; Paths=@('src/Controller/CartController.php','data/routes.csv','public/index.php') },
 @{ Message='feat: build cart view and layout counter'; Paths=@('views/cart','views/layout.php','views/catalog/index.php','public/assets/css/style.css') },
 @{ Message='test: cover cart scenarios and document setup'; Paths=@('tests/cart_scenarios.php','README.md','.gitignore') }
)
foreach($group in $groups){ foreach($path in $group.Paths){ git add -- $path }; git diff --cached --quiet; if($LASTEXITCODE -ne 0){ git commit -m $group.Message } }
Write-Host 'История коммитов практической №9 подготовлена.' -ForegroundColor Green
