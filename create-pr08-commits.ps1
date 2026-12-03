$ErrorActionPreference = 'Stop'
if (-not (Test-Path '.git')) { throw 'Откройте PowerShell в папке проекта практической №7 (там должна быть папка .git). Сначала скопируйте сюда файлы практической №8.' }
if ((git status --porcelain).Length -eq 0) { throw 'Нет изменений для коммита. Убедитесь, что файлы практической №8 скопированы в проект.' }

function Commit-Staged([string]$Message) {
    git diff --cached --quiet
    if ($LASTEXITCODE -ne 0) {
        git commit -m $Message
        if ($LASTEXITCODE -ne 0) { throw "Не удалось создать коммит: $Message" }
    }
}

git add data/products.json data/categories.json data/catalog_cases.csv src/Model/Product.php src/Model/Category.php
Commit-Staged 'feat: add Product and Category models with dataset'

git add src/Repository/JsonFileReader.php src/Repository/ProductRepository.php src/Repository/CategoryRepository.php
Commit-Staged 'feat: add JSON repositories for catalog data'

git add src/Controller/CatalogController.php public/index.php
Commit-Staged 'feat: connect catalog controller to repositories'

git add src/Core/Router.php data/routes.csv views/catalog/index.php views/catalog/show.php
Commit-Staged 'feat: add product details and catalog filtering'

git add public/assets/css/style.css README.md tests/catalog_cases.php
Commit-Staged 'test: document and verify catalog scenarios'

Write-Host 'Готово. Проверьте историю командой: git log --oneline -8' -ForegroundColor Green
