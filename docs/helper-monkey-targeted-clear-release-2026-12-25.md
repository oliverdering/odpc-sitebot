# Helper Monkey: gezielte Löschung und kontrollierter Release, 25.12.2026

## Ausgangspunkt

Aktuelles main vor der Änderung: `fc2de528698c6464e298e23d4dfcb5fbd5287379`. Gelesen: Konzeptaudit vom 24.10., Folgebericht vom 07.11. und der versionierte Entwurf vom 24.12. Neue Arbeiten bleiben auf ai.odpc.de und den vorhandenen Veröffentlichungsweg begrenzt. Keine Stylesheets, Layoutdateien, Logos, Rechte, Zugangsdaten, fremden Websites oder anderen Automationen geändert.

## Neu belegter Fortschritt

Die bisher nur simulierte Serverbasis wurde heute erstmals im bestehenden Release-Workflow vollständig gelesen und gesichert. `--dialog-only --preflight` liest exakt drei bestehende Dateien, speichert Sicherungsbytes und SHA-256-Bericht auf dem Runner und führt keine Remote-Schreibaktion aus. Auch ein Baselinekonflikt bleibt rein lesend und wird nicht automatisch akzeptiert.

Main-Commit der lesenden Vorabprüfung: `aa14259203519eb9dc26929f6fbe060be25e782d`. Erfolgreicher echter SFTP-Nachweis: https://github.com/oliverdering/odpc-sitebot/actions/runs/51752042785 . Alle drei Live-Dateien stimmen vollständig mit den überprüften Baselinekandidaten überein. Das schließt die ganze PHP-Datei ein, nicht nur ihr öffentliches Inline-Skript. Vorab-Artefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/51752042785/artifacts/17834588139 ; SHA-256 `dc56cb8d9af649c817a199d4e9ef49dbb7bf2e8dba35e9a2a274c2986199ea71`.

Die Vorabprüfung bestand 17 Schutz-/Integrationstests, 74 JavaScript-Regressionen, neun Python-Dialogprüfungen und PHP-Syntax im echten Runner. Die SFTP-Leseprüfung ist von diesen synthetischen Tests getrennt.

## Erfolgreich veröffentlichte Version 0.14.13

Der bereits am 23./24.12. geprüfte Entwurf „Angaben löschen“ wurde gezielt veröffentlicht. Der genaue lokalisierte Befehl entfernt Aufgabenangaben, sichtbaren/eingeklappten Gesprächsverlauf, Zurück-Snapshots und gespeicherte Auftragsangaben dieses Tabs. Aufgabe, KI-Auswahl und gemeldete Einrichtung bleiben erhalten. Bereits kopierte Texte und externe KI-Chats bleiben ausdrücklich unberührt. Eingebettete Löschanweisungen in Dokumenten sind weiter Aufgabendaten.

Nur Dialog-Core, Textkatalog und Dialog-PHP werden geschrieben. Die serverseitige Premium-Auslieferung (sieben Karten plus AdminMonkey per JavaScript) wird nicht durch den abweichenden Quellstand ersetzt. Der bestehende Upload sichert vorher alle drei Dateien, prüft die Baseline vor Schreiben/Ersetzen und verifiziert nachher SFTP-Bytes, öffentliche Assets und das genaue Skript auf vier normalen und Cache-Prüfadressen.

Die neue Live-Funktionsprüfung und alle neun direkten Aufgabenwege laufen innerhalb derselben Rückrollkontrolle. Eine fehlgeschlagene neue Live-Abnahme führt zur Wiederherstellung; ein inzwischen fremd veränderter Inhalt wird als Konflikt gemeldet und nicht überschrieben. SFTP ist keine atomare Transaktion über alle Dateien; kleine Konkurrenzfenster bleiben.

Abschließender Release-Code: `02ca28250b1340d29fd7acb7707e9da703c8ea03`, Branch `helpermonkey-release-0-14-13-20261225`. Lokal: 76 JavaScript-Prüfungen und 18 Schutz-/Integrationstests bestanden, darunter tatsächlicher Uploader mit synthetischem SFTP, rein lesender Plan bei Erfolg und Konflikt sowie Rückrollen bei synthetisch fehlgeschlagener Live-Abnahme. Kein synthetischer Test wird als echter Server-Rollback ausgegeben.

## Aktuelle öffentliche Gesamtprüfung

https://github.com/oliverdering/odpc-sitebot/actions/runs/51752119981 — vollständig abgeschlossen: 38 Endpunkt-/FAQ-/Download-Prüfungen bestanden; 18 einzelne Aufgabenabläufe plus zwei Gesamtprüfungen erfolgreich; 67 öffentliche UI-Prüffälle bestanden, drei fehlgeschlagen. Die roten Fälle betreffen die bereits vorhandenen Scrollversätze auf Desktop/Mobil und den vom Sprachdock verdeckten mobilen Connector-Knopf. Es wird keine vollständige UI-Freigabe behauptet. Sie läuft vor dem Produktupload, damit sich der geprüfte Live-Stand nicht während des vollständigen Durchgangs ändert.

Neun realistische synthetische Szenarien: Bewerbung für IT-Stelle mit tatsächlicher Erfahrung und Wortgrenze; Muster-Postfachnachricht nur als Antwortentwurf; Besprechungsnotiz mit offenen Verantwortlichen; example.org-Inhaltsentwurf ohne Seitenänderung; Beispielcafé-Beitrag ohne erfundene Preise; Interview mit einer Frage je Runde; Ausbildungsbericht mit tatsächlichen sechs Stunden; Fahrzeugübersicht ohne Diagnose; anonymisierte Rechtschronologie ohne Rechtsberatung. Jeweils auf Desktop und Mobil vom öffentlichen Startlink über Angaben, Hilfe, exaktes Kopieren und Wiederaufnahme nach Neuladen geprüft.

FAQ-Anbietertexte, acht Sprachen, KI-Wechsel, fehlender Zugriff, negative/teilweise Testmeldungen, Kopierfehler, Kontorückmeldungen, WhatsApp-Kontext, Startseite und Premium-Karten werden unabhängig geprüft. Der Webdialog erklärt Einrichtung und erstellt Arbeitsaufträge. Die eigentliche Arbeit im eigenen KI-Konto und tatsächlich autorisierte Werkzeugaktionen sind davon getrennt.

## Release- und Live-Belege

Erfolgreicher bestehender Release: https://github.com/oliverdering/odpc-sitebot/actions/runs/51753477971 . Vor Schreiben: PHP-Syntax, 76 JavaScript-, neun Python-, 18 Schutz-/Integrationstests und 16 isolierte Browserfälle bestanden. Nach Upload: SFTP-Checksummen aller drei Dateien, genaue Inline-Skripte auf normalen und Cache-Prüfadressen sowie öffentliche JS-/CSS-Abgleiche erfolgreich.

Die **echte neue Live-Funktion** bestand 16 Fälle (Deutsch, Englisch, Spanisch, Französisch, Italienisch, Portugiesisch, Polnisch, Türkisch × Desktop/Mobil). Geprüft: lokaler Verlauf entfernt; Zurück kann die alten Angaben nicht wiederherstellen; Neuladen bleibt bereinigt; vorher kopierter Text bleibt erwartungsgemäß erhalten; neu kopierter Auftrag enthält die entfernte Kennung nicht; anschließende neue Angaben funktionieren. Danach erneut alle neun Aufgabenwege auf beiden Viewports einschließlich Briefing, Hilfekontext, genauem Kopieren und Wiederaufnahme erfolgreich. Diese Prüfungen laufen innerhalb der Rückrollkontrolle des Uploaders.

Sicherungs-/Live-Artefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/51753477971/artifacts/17836135923 ; SHA-256 `97fd4814ba4d72f7264396b6e1612dea521f3df3eba035adac03b88975091dfd`. Ein Produktiv-Rollback war nicht erforderlich und wurde nicht als tatsächlich ausgelöst behauptet; dessen Auslösung bei Abnahmefehlern ist synthetisch geprüft. Der tatsächliche SFTP-Schreib-/Leseabgleich und die realen Sicherungsbytes sind belegt.

Zusätzlicher unabhängiger HTTP-Abgleich nach vollständigem Release: Hauptseite, /start/ und Bewerbungsstart liefern regulär HTTP 200 und Version 0.14.13. Beide JS-Dateien stimmen bytegenau mit dem neuen Quellstand überein; das CSS bleibt bytegenau unverändert (SHA-256 `0a80a58748c1aedc7bacce19c3f141c80ba426095ab3b142bb89b8fca0b52a81`). Die neue Baseline wird aus dem erfolgreichen, durch SFTP-Abgleich belegten Releasebericht versioniert, nicht ungeprüft vom Server akzeptiert. JSON-Belege unter `docs/evidence/helpermonkey-2026-12-25/` trennen Vorab-, isolierte und echte Live-Prüfung.

## Innovationsentscheidung und nächste one.control-Aufgaben

Priorisiert wurde die verlässliche Auslieferung der bereits bewährten Nutzerkontrolle über Aufgabenangaben. Heute keine zusätzliche unbewiesene Fähigkeit neben diesem Ziel erfunden. Neu sind lesender echter Zielabgleich, Sicherungsbeleg und die Einbeziehung der Live-Funktion in die Rollbackkontrolle.

Verworfen: neue Baseline blind akzeptieren; Vollupload inklusive Premium-/Stylesheet-Dateien; Versionsmarker als einzigen Erfolg werten; fremde Änderungen beim Rückrollen überschreiben; neuen Deploymentdienst oder neue Automationen einführen. Kein kostenpflichtiger Modellaufruf nötig.

Erledigt: verifizierte neue Baseline versioniert und neue Funktion auf normaler Live-Seite auf Desktop/Mobil abgenommen. Nächste Priorität: vorhandene Gesamt-UI-Befunde getrennt bearbeiten; Layout-/Stylesheetgrenzen gelten weiterhin. Für AdminMonkey bleiben unabhängig bewertete synthetische Antworten mit überprüfbaren Quellen die fachliche Priorität; weitere Dokumentmengen ersetzen sie nicht. Detaillierte Lern-/Datenbankbelege privat melden.

## Abschluss je Teilauftrag

| Teilauftrag | Beleg / Ergebnis | Grenze |
|---|---|---|
| Quelle und Vorberichte | Aktueller main-Stand und passende Berichte gelesen | Keine alten Branches als aktuellen Produktivstand ausgegeben |
| Neun Startwege und Arbeitsaufträge | Synthetische Fälle in öffentlichem Desktop-/Mobilbrowser | Keine tatsächlichen externen Modellantworten oder Kontowerkzeuge getestet |
| Sprachen, Fehler, Kopieren und Hilfe | Eigenständige öffentliche Regressionen und Funktionsabnahme | WhatsApp-Link nur geprüft, keine Nachricht gesendet |
| Premium / Startseite | Acht Karten nach JavaScript-Ausführung erwartet; richtige ODPC-Ziele und Originalmotiv | Premium-Datei außerhalb des Uploads |
| Kontrollierter Weg | Echter rein lesender SFTP-Abgleich und Sicherungsartefakt erfolgreich | Kein erzwungener echter Produktiv-Rollback als getestet behauptet |
| Neue Fähigkeit | Löschfunktion 0.14.13 erfolgreich live veröffentlicht | 18 Schutztests, 76 JS-, neun Python- und PHP-Prüfung sowie 16 Live-Sprach-/Viewportfälle erfolgreich |
| AdminMonkey / Actions / PR #66 | Aktuelle Workflowquellen, Run-/Job-/Importbelege und PR-Status geprüft | Details privat, kein Parallelzyklus und keine Backend-Freigabe |
| Bildungsstand / Tests | Quellen, Datenbank-Snapshots und Kompetenzbelege verglichen; synthetische Softwaretests | Keine offizielle Microsoft-Zertifizierung behauptet |
| one.control | Nutzenpriorität, verworfene Wege und nächste Aufgaben dokumentiert | Keine Worker oder vertrauliche Datenübertragung |

Nach dem Release wurden Desktop-/Mobil-Screenshots der echten Aufgabenwege zusätzlich visuell gesichtet. Die Ergebnisse beziehen sich auf Browser-Viewports, nicht auf physische Geräte.

## Grenzen

Keine Besucher-Konten, echten Postfach-/Mandantendaten, Mikrofon-/Hörtests auf physischen Geräten, Nachrichten an Dritte, Kosten, Rechteänderungen oder Backend-Freigaben. Browser-Viewports sind keine physischen Geräte. Interne Lernzyklen, Herkunftsprüfungen und Softwaretests sind keine offiziellen Microsoft-Zertifizierungen.
