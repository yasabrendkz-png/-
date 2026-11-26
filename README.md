# Yasmin — резюме-кітап (PWA + PHP + MySQL)

Жоба GitHub-та сақталады, ал XAMPP арқылы деректер қорымен бірге компьютерде іске қосылады.

- **GitHub Pages (статикалық нұсқа):** https://yasabrendkz-png.github.io/Yasmin.lab.rez-2/
- **XAMPP (толық нұсқа, MySQL-мен):** http://localhost/Yasmin.lab.rez-2/

## Құрылымы

| Файл | Қызметі |
|---|---|
| `index.html` | Қосымша-кітап (резюме, пәндер, тапсырмалар, жазбалар, байланыс формасы) |
| `messages.html`, `messages.js`, `messages.css` | Деректер қорындағы хабарламаларды көрсету беті |
| `config.php` | MySQL-ге PDO арқылы қосылу (host, база, логин, пароль) |
| `messages_api.php` | GET — хабарламалар тізімі, POST — жаңа хабарламаны сақтау |
| `tasks_api.php` | Тапсырмалар: тізім, қосу, белгілеу, өшіру, синхрондау |
| `database.sql` | `yasmin_book` қоры және `messages`, `tasks` кестелері |
| `manifest.json`, `sw.js`, `icon-*.png` | PWA: телефонға орнату және офлайн режим |

## XAMPP-та іске қосу

1. XAMPP Control Panel → **Apache** және **MySQL** → **Start**.
2. Жобаны `C:\xampp\htdocs\Yasmin.lab.rez-2` папкасына салу:
   `git clone https://github.com/yasabrendkz-png/Yasmin.lab.rez-2.git` (htdocs ішінде)
   немесе GitHub → **Code → Download ZIP** → htdocs-қа ашу.
3. http://localhost/phpmyadmin → **Импорт** → `database.sql` → **Вперёд**.
4. Браузерде ашу: http://localhost/Yasmin.lab.rez-2/
5. Тексеру: «Байланыс» формасынан хабарлама жіберу → phpMyAdmin-де `yasmin_book.messages` кестесінде жаңа жол пайда болады; «Тапсырмалар» `tasks` кестесіне сақталады. Баптауларда «Деректер қоры: 🟢 MySQL қосылған» жазуы шығады.

MySQL паролі бос емес болса, `config.php` ішіндегі `DB_PASS` мәнін өзгертіңіз.

## Өзгерістерді GitHub-қа жіберу

```
cd C:\xampp\htdocs\Yasmin.lab.rez-2
git add .
git commit -m "Жаңарту"
git push
```

GitHub Pages PHP мен MySQL-ді орындамайды, сондықтан онда кітап статикалық түрде ашылады, ал тапсырмалар браузер жадында сақталады.
