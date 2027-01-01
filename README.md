# Ham Inventory

Deutschsprachige Verwaltung für Amateurfunkgeräte. Version **0.1.0-dev** ist eine erste Testfassung für eine Person im lokalen Netz.

[Einrichtung](INSTALL.md) · [Zielumfang](docs/Ham-Inventory-Spezifikation.md) · [Prüfbericht](docs/Tests.md)

Nach der Anmeldung ein Gerät mit Inventarnummer, Hersteller und Modell anlegen. Über die Geräteseite Bestandsdaten ändern oder einen erfolgreich installierten Stand dokumentieren. Die Suche findet auch Orte und die im aktuellen Stand eingetragenen Betriebsarten. Ausgemusterte Geräte behalten ihre Nummer.

## Stand vom 01.01.2027

Die erste Migration trennt Hersteller, Modell, Revision und Gerät. Geräte haben eine dauerhafte UUID. Pro Gerät hält die Tabelle configurations unveränderliche Inhaltsstände mit Beginn und optionalem Ende in UTC. Eine Transaktion sperrt das Gerät, schließt den alten Zeitraum und legt den neuen an. Ein eindeutiger Index erlaubt nur einen offenen Stand.

Firmware, Codeplug, CPS und Kabel sind vorerst Textangaben. Funktionen werden manuell eingetragen. Zubehörbestand, Ortsverlauf, Kompatibilitätsprüfung, Dateiarchiv, APRS-Verwaltung, PDF/QR, Import und Export sind offen. Keine Freigabe für produktive Bestände. Lizenzentscheidung ausstehend.

Keine externen PHP-Pakete. Keine privaten Daten, Gerätebilder, Kennwörter oder Sicherungen ins Repository übernehmen.
