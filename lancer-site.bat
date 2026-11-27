@echo off
cd /d "%~dp0"
if not exist "C:\xampp\php\php.exe" (
  echo PHP introuvable dans C:\xampp\php. Verifie que XAMPP est bien installe dans C:\xampp.
  pause
  exit /b
)
echo Site Abonio lance sur http://localhost:8000
echo Ferme cette fenetre pour arreter le site.
start "" http://localhost:8000
"C:\xampp\php\php.exe" -S localhost:8000 -t public
