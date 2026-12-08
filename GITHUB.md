# Subir a GitHub

1. Crea un repositorio vacío, por ejemplo:

```text
caso09-cotizaciones-imprenta
```

2. En VS Code, desde la carpeta del proyecto:

```powershell
git init
git add .
git commit -m "Estructura inicial Caso 09"
git branch -M main
git remote add origin URL_DEL_REPOSITORIO
git push -u origin main
```

3. Verifica en GitHub que aparezcan `public/`, `src/`, `sql/`, `tests/`, `docs/` y `README.md`.
