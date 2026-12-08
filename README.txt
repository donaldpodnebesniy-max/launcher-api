API ЛАУНЧЕРА НА RENDER (бесплатно) + TiDB Cloud (бесплатная MySQL) + GitHub Releases (файлы игры)

1) БАЗА (TiDB Cloud Starter, бесплатно)
   - tidbcloud.com -> регистрация -> Create cluster (Starter, бесплатный).
   - Кнопка Connect -> Generate password. Запишите: Host, Port (4000), User, Password, Database.
   - Вкладка SQL Editor: вставьте содержимое launcher.sql и выполните.

2) GITHUB
   - Создайте репозиторий и загрузите ВСЕ файлы из этой папки (Dockerfile, render.yaml, index.php, папка api).
   - В этом же репозитории: Releases -> Create a new release, тег v1.
     Прикрепите: archive_config.zip, archive_img1.zip, archive_img2.zip, archive_lite.zip,
     archive_txd1.zip, archive_txd2.zip и launcher_space.apk (каждый файл до 2 ГБ).
     Ссылка на файл будет вида https://github.com/ЛОГИН/РЕПО/releases/download/v1/archive_lite.zip

3) RENDER
   - render.com -> New -> Web Service -> подключите репозиторий -> Runtime: Docker -> Instance: Free.
   - Environment (переменные):
       DB_HOST      host из TiDB
       DB_PORT      4000
       DB_NAME      имя базы из TiDB
       DB_USERNAME  user из TiDB
       DB_PASSWORD  пароль из TiDB
       DB_SSL       1
       FILES_URL    https://github.com/ЛОГИН/РЕПО/releases/download/v1
   - После деплоя откройте https://ВАШ-СЕРВИС.onrender.com/api/api1.php - должен показаться JSON.

4) UPTIMEROBOT (чтобы сервис не засыпал)
   - uptimerobot.com -> Add New Monitor -> HTTP(s) -> URL https://ВАШ-СЕРВИС.onrender.com/ -> интервал 5 минут.

5) ЛАУНЧЕР
   - В ClientSettings.java: HOST_URL = "https://ВАШ-СЕРВИС.onrender.com/"
