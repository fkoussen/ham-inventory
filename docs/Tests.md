# Prüfbericht 0.1.0-dev · 01.01.2027

PHP 8.4.27 mit PDO MySQL, MariaDB 11.8.9, Linux. Syntaxprüfung beider PHP-Programmdateien und HTTP-Test erfolgreich.

- T01 teilweise geprüft. Zwei Exemplare desselben Modells haben unterschiedliche URLs. Doppelte Inventarnummer wird abgelehnt.
- T02 teilweise geprüft. A → B → A erzeugt drei Einträge. Nur der letzte bleibt aktiv. Bei fehlender Firmware wird die Transaktion zurückgerollt.
- T07 teilweise geprüft. Ersteinrichtung, Anmeldung, Bearbeitung, HTML-Escaping, Suche nach aktivem Modus und Abmeldung einschließlich erneutem Detailaufruf bestanden.

Keine vollständige Abnahme. T03–T06, Synology, MySQL, Darstellung auf Mobilgeräten, gleichzeitige Änderungen und Wiederherstellung sind ungeprüft.

## Test wiederholen

Ausschließlich mit neuer Wegwerfdatenbank und eigener Testkonfiguration arbeiten. Der Test erzeugt ein zufälliges Kontopasswort und Testgeräte. In der Projektwurzel mit `php -S 127.0.0.1:8515 -t public` starten. Im zweiten Terminal HAM_SETUP auf den Einrichtungsschlüssel der Testkonfiguration setzen und `python3 tests/web.py` ausführen. Anschließend die Testinstanz stoppen.
