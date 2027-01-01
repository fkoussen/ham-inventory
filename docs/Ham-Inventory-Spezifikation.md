# Ham Inventory · Fachliche und technische Spezifikation

Dokument 0.1.0 · 01.01.2027 · Erstentwurf · angestrebtes Software-Release 1.0.0

Diese Datei beschreibt das gewünschte Verhalten. Sie ist unabhängig von Chatverlauf, KI-Anbieter und Entwicklungswerkzeug. Eine Implementierung oder Freigabe ist damit noch nicht belegt. Die Anforderungen beschreiben den Zielumfang. Welche davon im ersten Release enthalten sein müssen, ist noch festzulegen.

## So wird die Datei fortgeschrieben

Im Projekt unter docs/Ham-Inventory-Spezifikation.md führen. Bei Änderungen die betroffenen IDs beibehalten, neue IDs ergänzen und entfallene als abgelöst kennzeichnen. Dokumentversion, Datum, Änderungsverlauf und Prüffälle gemeinsam aktualisieren. Das Repository mit Quellcode, Abhängigkeitssperrdateien, Datenbankmigrationen, Tests und Dokumentation pro Release markieren. Ein Git-Tag identifiziert den Quellstand. Ein exakter Wiederaufbau erfordert zusätzlich die passende Laufzeit und Build-Umgebung. Private Bestände separat sichern.

**Kopierbarer Auftrag für ein anderes Modell**

> Lies diese Spezifikation und, sofern vorhanden, den angegebenen Projektstand mit Tests und Migrationen. Gewünschte Änderung: [Beschreibung]. Betroffene Anforderungen: [IDs]. Nenne Widersprüche und offene Entscheidungen. Aktualisiere Spezifikation, Prüffälle und Änderungsverlauf. Wenn eine Umsetzung beauftragt ist, ändere den vorhandenen Code gezielt. Erhalte bestehende IDs, QR-Ziele, Dateien und Historien. Liefere migrationsfähige Änderungen, Testresultate, Versionsstand und Rückkehranleitung. Kennzeichne ungetestete Punkte. Falls der Quellstand fehlt, benenne das Ergebnis als Neuimplementierung. Keine privaten Daten oder Zugangsdaten veröffentlichen.

## Ziel und Betrieb

Eine Person soll vor einem Einsatz in wenigen Schritten sehen, welches Gerät eine Funktion aktuell beherrscht, welcher Akku und welches Kabel passen und wo die Teile liegen. Unterwegs genügt eine Kurzkarte. Bei späteren Änderungen muss sich eine bewährte Konfiguration wiederfinden lassen.

- SYS-01 · PHP 8.x und MariaDB auf Synology DS220+ mit Web Station, ohne Docker-Pflicht. Installation auch auf üblichen PHP-Webservern anstreben. MySQL-Kompatibilität separat testen. Deutsch, übersetzbare Texte, responsive Oberfläche, Hell- und Dunkelmodus. Lokaler Betrieb ohne Cloud-Konto.
- SYS-02 · Browserinstallation prüft Laufzeit, Erweiterungen, Datenbankzugang und Schreibrechte. Nach erfolgreicher Einrichtung Installation sperren. Versionsnummer anzeigen. Keine fest verdrahteten Namen, Orte oder Rufzeichen.
- SYS-03 · Startseite mit Suche und Filtern. Geräteseite mit aktuellem Stand, Technik, Funktionen, Software, Zubehör, Bedienung, Verlauf und Kartenvorschau. Eigene Übersichten für Stammdaten, Archiv, Orte und Funkkennungen.

## Geräte und Bestand

- GER-01 · Hersteller → Modell → Hardware-Revision → Einzelgerät. Gemeinsame Technik einmal pflegen. Je Exemplar dauerhafte eindeutige Inventarnummer, stabile technische ID, Seriennummer, Foto, Status, Kaufdatum, Preis, Händler, Garantie, Notizen. Nummern ausgeschiedener Geräte nicht wiederverwenden.
- GER-02 · Beliebig viele Modelle verschiedener Marken über Plattformen und gegenseitige Beziehungen verbinden. Vollständig, teilweise, andere Firmware oder vermutet unterscheiden. Revision, Quelle und Abweichungen festhalten. Übernahme ausgewählter Daten mit Vorschau. Kompatibilität von Firmware, CPS, Codeplug, Kabel und Akku getrennt bestätigen. Keine automatische Freigabe über Beziehungsketten.
- GER-03 · Hand-, Mobil-, Stationsgeräte und weitere frei pflegbare Arten. RX- und TX-Bereiche getrennt, je Band Leistungsstufen, VFO-Anzahl, Dual Watch, echter Doppelempfang, Duplex, Speicher, Zonen, Maße, Gewicht und Schutzklasse. Mehrere Antennenwege mit Zweck, Band, intern/extern, Anschluss, Stecker/Buchse, Impedanz und RX/TX. GPS-Antenne separat.
- ZUB-01 · Zubehörtyp und eigenes Exemplar trennen. Modelle und Zubehörtypen beidseitig mehrfach verknüpfen. Eigene Kabel, Antennen, Akkus, Lader, Headsets und Taschen mit Inventarnummer, Zustand und Ort. Kabel mit Steckern, Chipsatz, Treiber und Foto. Kompatibel, vorhanden, eingesetzt und verfügbar getrennt zählen.
- ZUB-02 · Akkuvarianten mit Spannung, Technologie, mAh, Wh und Ladewegen. USB-C am Akku oder Gerät, A-auf-C bzw. C-auf-C, Standlader optional oder nötig, externe Speisung und Betrieb beim Laden. Je Akku Messwerte mit Datum, Ladezustand und Zuordnung. Unbekannter Ladezustand zählt nicht als geladen.
- ORT-01 · Frei benannte hierarchische Orte und bewegliche Behälter. Stammort, aktueller Ort, Einsatzstatus und Verlauf für Geräte und Zubehör. Ortswechsel eines Koffers verändert den abgeleiteten Ort des Inhalts. Kreisbezüge verhindern.

## Software und Zeitverlauf

- SW-01 · Frei benannte Firmwarefamilien einschließlich Original und Alternativen, CPS (Programmiersoftware), Treiber und Werkzeuge mit stabilen IDs. Pro Version Datum, Quelle, Hinweise, Betriebssystem, unterstützte Revisionen und archivierte Binärdateien. Installiert, zuletzt genutzt, zuletzt archiviert und neueste bekannte kompatible Version separat anzeigen. Versionsreihenfolge explizit pflegen, wenn Bezeichner mehrdeutig sind.
- SW-02 · Jeder Codeplug-Upload erzeugt eine eigene unveränderliche Version mit Erstellungswerkzeug, Firmwarebezug, Änderungsnotiz und Datei. Entwurf, letzte Nutzung und tatsächliche Installation unterscheiden. Zonen mit Reihenfolge, Namen, Kanalzuordnung und Hinweisen pro Version speichern.
- SW-03 · Eine bestätigte Installation schließt den bisherigen Zeitraum und eröffnet atomar einen neuen. Pro Gerät höchstens ein offener Konfigurationsstand. Zeitpunkt, Firmware, Codeplug, CPS, Kabel, Notiz, Testergebnis und Stand der Bedienhinweise sichern. Auch Rückwechsel protokollieren. Fehlversuche und reine Uploads ersetzen keinen aktiven Stand. Bei Firmwarewechsel Übernahme des Codeplugs ausdrücklich bestätigen oder als unbekannt kennzeichnen.
- FUN-01 · Erweiterbare Funktionsmatrix je Hardware- und Firmwareversion. Unter anderem FM, SSB, DMR, D-Star, C4FM, GPS, APRS, KISS, Bluetooth und Mesh-Systeme. RX/TX, Einschränkungen, experimentell, unbekannt und nicht unterstützt unterscheiden. Versionsgrenzen und Ausnahmen pflegen. Suche nach aktuell möglichen Funktionen und Vergleich mit Alternativen einschließlich Funktionsverlusten.
- BED-01 · Optionale Vorgabefelder für Flash-Modus, Firmwareinstallation, Bootloader, Reset, Sicherung, Wiederherstellung, 1750-Hz-Rufton, VFO, Zonen, Leistung, GPS, APRS und Tastensperre. Beliebige weitere Felder mit Titel und Freitext. Modellstandard → Firmwareversion → individuelle Konfiguration. Je Feld vererben, ersetzen oder ausblenden. Gültigkeit von Anleitungen für alternative Firmware prüfen.
- BED-02 · Zusatztasten am Modell benennen und zählen. Belegung je Konfiguration für kurz, lang, doppelt und Kombinationen einschließlich PTT. Änderungen dürfen frühere Belegungen nicht überschreiben.
- APR-01 · Mehrere Rufzeichen. Pro Konfiguration System, Rufzeichen, SSID, Aktivierung, Symbol, Frequenz, Pfad, Intervall und Statustext. Vollständige Kennung ableiten. Übersicht freier und belegter SSIDs je Rufzeichen und System mit Warnung bei aktiven Doppelbelegungen. Historie separat anzeigen. Gültigkeitsregeln je System trennen.

## Ausgabe und Austausch

- KAR-01 · PDF 85 × 55 mm, Vorder- und Rückseite, einzeln oder A4 mit Schnittmarken. Vorne Foto, Modell, ID, Bänder, Leistung, Modi, Firmware, Codeplug, aktuelle APRS-Kennung und Stand. Hinten ausgewählte Tasten, Rufton, Zonen, Hinweise und QR-Code. Pro Hinweis Druckauswahl, Vorschau und Warnung bei Überlauf. Keine stillen Kürzungen.
- KAR-02 · QR-Code und optionale Aufkleber verweisen über stabile Geräte-ID zur Detailseite. Basisadresse konfigurierbar. Für bestehende Drucke muss die Adresse erreichbar bleiben. Zugriff gemäß Berechtigung. Karte bleibt offline lesbar.
- ARC-01 · Bedienungsanleitungen, Schaltpläne, Kaufbelege, Fotos und Binärdateien getrennt vom öffentlich erreichbaren Webverzeichnis ablegen. Berechtigte Downloads, Größenprüfung und Datensicherung mit Datenbank und Dateien. Reparaturen, Messungen mit Einheit und Datum sowie Wartungsnotizen je Exemplar.
- EXP-01 · Versionierter JSON-Austausch für Modelldaten mit Feldfreigabeliste, Importvorschau und Dublettenprüfung. Keine persönlichen Daten, freien privaten Notizen, lokalen Pfade, Binärdateien oder individuellen Konfigurationen im Community-Export. Privater Gesamtexport separat.

## Vorgeschlagenes Datenmodell

| Entitäten | Beziehung oder Regel |
|---|---|
| Hersteller, Modell, Revision, Gerät | jeweils 1:n, öffentlich verwendete UUID stabil |
| Plattform, Modellbeziehung, Kompatibilität | n:m, Beziehungspaar nur einmal speichern |
| Bandbereich, Leistungsstufe, Anschluss, Taste | mehrere je Modell bzw. Revision |
| Software, Version, Archivdatei | 1:n je Stufe, Dateien nie still ersetzen |
| Codeplug, Codeplugversion, Zone, Kanal | versionierte Zuordnung und Reihenfolge |
| Gerät, Konfigurationsstand, Tastenbelegung, Funkkennung | Verlauf mit Beginn inklusive und Ende exklusive |
| Funktion, Firmwareversion, Revision | Zuordnung mit Unterstützungsgrad |
| Zubehörtyp, Modell, Zubehörstück | n:m für Typen, 1:n für eigenen Bestand |
| Ort, Behälter, Ortswechsel | zeitliche Zuordnung mit Zyklusprüfung |

Stabile Fremdschlüssel erhalten. Referenzierte Stammdaten archivieren. Bei nachträglichen Änderungen historische Werte über versionierte Referenzen oder unveränderliche Kopien bewahren.

## Abnahme vor Freigabe

| Fall | Vorgehen und erwartetes Ergebnis |
|---|---|
| T01 GER-01/02 | Zwei gleiche Geräte und ein Rebranding anlegen. Drei eindeutige IDs, keine automatische Firmwarefreigabe. |
| T02 SW-01/02/03 | A installieren, B hochladen, B installieren, zu A zurückkehren. Drei Zeiträume, genau einer aktiv. Upload allein ändert nichts. |
| T03 FUN-01/BED-01/02 | Tasten und Modus ändern. Vergleich zeigt Zu- und Abgänge, alter Stand bleibt lesbar. |
| T04 ZUB-01/02/ORT-01 | Einen Akku zwei Modellen zuordnen und im Koffer verschieben. Ein physisches Stück, korrekter Ort und keine doppelte Reserve. |
| T05 APR-01/KAR-01/02 | Gleiche aktive Kennung zweimal vergeben. Warnung prüfen, Kennung ändern und neu drucken. Alter QR-Code öffnet denselben aktuellen Eintrag. Druck bei 100 Prozent nachmessen. |
| T06 EXP-01 | Mit markierten Testdaten exportieren und in leeren Bestand importieren. Modell vollständig, keine privaten Testwerte enthalten. |
| T07 SYS-01/02/03 und ARC-01 | Neuinstallation, mobile Suche, Sicherung, Update und Wiederherstellung testen. IDs, Dateien und Verlauf vergleichen. Erneuter Migrationslauf erzeugt keine Duplikate. |

## Veröffentlichung und offene Entscheidungen

Geplant ist ein öffentliches GitHub-Projekt ham-inventory. Pro Release vollständiges ZIP, Quellstand, README, INSTALL, UPDATE, CHANGELOG, Lizenz, Datenmodell, Migrationen und Testbericht. Vor Updates Sicherung und Wiederherstellungsweg dokumentieren. Private Archive und echte Konfigurationen aus dem Repository ausschließen.

Offen bleiben Lizenz (Vorschlag MIT), Benutzer- und Rechtekonzept, unterstützte PHP- und Datenbankversionen, PDF- und QR-Bibliotheken sowie Releaseumfang. Spätere Optionen sind automatische Releaseprüfung, Bestandsstatistik, Tabellenexport und Wartungserinnerungen.

## Änderungsverlauf

0.1.0 · 01.01.2027 · Erstfassung aus dem Projektgespräch. Alle Abnahmefälle sind geplant und noch nicht ausgeführt.
