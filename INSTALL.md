# Testinstallation auf Web Station

1. Eigene leere MariaDB-Datenbank mit utf8mb4 und separatem Benutzer anlegen. Nur auf diese Datenbank CREATE, SELECT, INSERT, UPDATE und ggf. REFERENCES gewähren.
2. Projekt in ein Verzeichnis außerhalb anderer Webfreigaben kopieren. In Web Station ausschließlich den Unterordner **public/** als Dokumentstamm des Portals einstellen. PHP ab 8.1 mit pdo_mysql und Sessions verwenden. Eine gepflegte PHP-Version wählen. PHP muss die übrigen Projektdateien lesen können (open_basedir prüfen) und ein beschreibbares Sitzungsverzeichnis haben.
3. config.example.php neben der Vorlage als config.php kopieren. Host, Port, Datenbank, Benutzer und Passwort anpassen. Für setup einen zufälligen Einmalschlüssel setzen, z. B. aus `openssl rand -hex 24`. Die Konfiguration nur dem Betreiber und PHP lesbar machen.
4. Über HTTPS im vertrauenswürdigen LAN aufrufen. Einrichtungsschlüssel und neues separates Passwort eingeben. Die Anwendung führt migrations/001.sql aus. Nach erfolgreicher Einrichtung erscheint die Anmeldung. Den setup-Wert in config.php wieder auf eine leere Zeichenkette setzen. Der vorhandene Kontoeintrag sperrt die Einrichtung.
5. Prüfen, dass weder /config.php noch /migrations/001.sql über das Portal oder eine weitere Webfreigabe abrufbar sind. Nur Testdaten verwenden. Keine Portweiterleitung ins Internet.

## Sicherung und Rückkehr

Vor Änderungen Schreibzugriff stoppen. Projektstand und config.php privat sichern. Mit `mariadb-dump --single-transaction -u USER -p DB > bestand.sql` die Datenbank außerhalb des Webverzeichnisses sichern. Rückkehr mit der passenden alten Programmversion und einer neuen, leeren Datenbank über `mariadb -u USER -p NEUE_DB < bestand.sql`. Verbindung in config.php umstellen und Anmeldung, UUIDs und Historie prüfen. Die ursprüngliche Datenbank bis zur Prüfung behalten. Es gibt noch keinen Updatepfad von einer Vorversion.
