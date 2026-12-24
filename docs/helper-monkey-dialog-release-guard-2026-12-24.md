# Helper Monkey: begrenzter Veröffentlichungsweg, 24.12.2026

## Ergebnis

Neuer, überprüfbarer Fortschritt gegenüber dem Entwurf vom 23.12.: Der bestehende Uploader hat einen Modus `--dialog-only`. Die Release-Workflow-Datei auf diesem Branch verwendet ihn. Nur `guide-core.js`, `dialog-copy.js` und `odpc-monkey-voice-interview.php` gehören zum Schreibumfang. Stylesheet, Seite, Premium-Plugin, Metadaten, Downloads und andere Websites bleiben außerhalb dieses Modus.

**Entwurf, kein Live-Release.** Basis ist main `dd9be78562c459117c887a36f762f148a5ca2cc7`. Branch `helpermonkey-dialog-release-20261224`. Die gestern geprüfte Löschfunktion wurde unverändert auf die aktuelle Basis übernommen. Layout, Stylesheets, Logos und Branding wurden nicht geändert. Kein experimentelles Backend freigegeben.

Gelesen: Konzeptaudit vom 24.10., Folgebericht zur Einzeltest-Rückkehr vom 07.11. und der Prüfbericht vom 23.12. auf `helpermonkey-clear-details-20261223`. Die bestehende breite Veröffentlichung würde weiterhin die serverseitige Premium-Auslieferung ändern: live sieben Karten plus AdminMonkey per JavaScript, im Quellstand acht serverseitige Karten. Dieser Stand wird nicht pauschal überschrieben.

## Zusammenhängende Verbesserungen

1. Exakte Dateiliste und drei vollständige SHA-256-Ausgangswerte sind Pflicht. Unbekannte Optionen, zusätzliche/falsch formatierte Baselines, fehlende Dateien, Symlinks und abweichende Inhalte brechen ab. Der begrenzte Modus ist auf das bestehende `/ai-odpc`-Ziel beschränkt und legt keine Remote-Verzeichnisse an. Die Baselinewerte sind aus dem überprüften main-Quellstand abgeleitete Kandidaten, **kein Nachweis bereits gelesener Live-PHP-Bytes**.
2. Die bestehende Dateisicherung und Rückrolllogik bleiben erhalten. Alle drei Zielstände werden vor dem ersten Schreiben gelesen und geprüft; vor Upload/Ersetzen folgt eine erneute Prüfung. Temporäre Uploadreste werden nach einem Fehler entfernt. Beim Rollback wird im begrenzten Modus ein inzwischen fremd veränderter Zielinhalt nicht überschrieben; ein Konflikt wird ausdrücklich protokolliert. SFTP bietet hier keine atomare Transaktion über alle Dateien; kleine Konkurrenzfenster bleiben. Keine stärkere Garantie behauptet.
3. Die Abnahme verlangt im begrenzten Modus das genaue neue Inline-Skript sowohl auf den normalen als auch auf den Cache-Prüfadressen der vier Startwege. Eine bloße vorhandene Versionsnummer reicht nicht. Ein simulierter veralteter kanonischer Inhalt führt zur Wiederherstellung. Der Sicherungsbericht behauptet keine unbestätigte vollständige Serversicherung mehr.

## Regressionen und Belege

- Acht Schutztests: exakter Umfang, Versionsabweichung in jeder der drei Dateien, korrekte Sicherungsbytes, fehlende Datei, Symlink, ungültige Baselines, Optionsfehler/fremde Website und spätere Abweichung.
- Vier zusätzliche Integrationstests verwenden den **tatsächlichen Uploader** mit synthetischen Datei-Inhalten und einem In-Memory-SFTP. Sie belegen: Abweichung verhindert alle Uploads; Symlink im Assetverzeichnis verhindert alle Uploads; Erfolg schreibt genau drei Ziele; veraltete kanonische Seite stellt exakt die vorherigen Bytes wieder her. Kein Serverkontakt in diesen Tests.
- Alle **zwölf** lokalen Schutz-/Integrationstests bestanden; Python-Kompilierung erfolgreich. Der erste CI-Stand prüft die acht Schutztests; spätere Abnahme-/Rollback-Ergänzungen einschließlich zwölf Tests sind lokal geprüft und im abschließenden Commit dokumentiert. Keine CI-Prüfung ungetesteter späterer Commits behauptet.
- Academy-Softwaretests mit synthetischen Antworten/Stubs durchgeführt; Ergebnisse und Bildungsstand privat dokumentiert. Kein Modellaufruf.
- Heutige öffentliche und isolierte Browserprüfung: https://github.com/oliverdering/odpc-sitebot/actions/runs/51541783666 — abgeschlossen: 38 Endpunkt-/FAQ-/Download-Prüfungen bestanden; 18 einzelne Aufgabenabläufe plus 2 Gesamtprüfungen bestanden; 76 JavaScript-Prüfungen und 16 isolierte Browserfälle bestanden. Die vollständige öffentliche UI-Prüfung bleibt mit 67 bestandenen und 3 fehlgeschlagenen Prüffällen rot. Die Fehler sind die bereits bekannten Scrollversätze auf Desktop/Mobil und der vom Sprachdock verdeckte mobile Connector-Knopf; keine neue vollständige Freigabe.
- Der begrenzte Uploader wurde nach dem CI-Commit `92a2faa46563230c27a446601a4950ce73c99bc3` noch um kanonischen Skriptnachweis, Konfliktschutz beim Rollback, Temp-Dateibereinigung und vier Integrationstests ergänzt. Abschließender Codecommit `a5f95864750a5b38b64312646538597c60a2d60b` ist lokal mit zwölf Tests geprüft; seine späteren Ergänzungen wurden nicht als vom ersten CI-Lauf geprüft ausgegeben.
- JSON-Belege: `docs/evidence/helpermonkey-2026-12-24/`. Originales Browserartefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/51541783666/artifacts/17750775451 ; SHA-256 `a41f8251f0f4bea46d22f8b36db9fb1b2cfb8aae44eadc788cdc3560962688b2`. Öffentliche JS-Dateien und CSS entsprechen weiterhin dem unveränderten main-Stand; /start/ liefert weiterhin Dialog 0.14.12. Keine Produktivdatei hochgeladen.

## Abschluss je Teilauftrag

| Teilauftrag | Nachweis | Grenze |
|---|---|---|
| Aktueller Stand/Vorberichte | Aktuelles main-Archiv, Konzeptaudit und passende Folge-/Entwurfsberichte gelesen | Regulärer GitHub-API-/Connector-Weg; keine Rechteänderung |
| Bewerbung, Postfach, Büro, Webmaster, Marketing, Interview, Berichtsheft, Auto, PraeLex | Je neun echte Startlinks auf Desktop und Mobil mit synthetischen Briefings, Hilfekontext, genauem Kopieren und Neuladen | Nur Webdialog und erzeugter Arbeitsauftrag, keine externen KI-Ergebnisse |
| Angaben und Ergebnisqualität | Bestehende Aufgabenprompts gegen Konzeptgrenzen geprüft; anonymisierte Chronologie, tatsächliche Stunden/Qualifikationen, keine erfundenen Preise, keine Diagnose oder Produktfreigabe | Modellantworten und private Kontowerkzeuge nicht ausgeführt |
| Sprachen und Fehlerfälle | Acht Dialogsprachen, Kontorückmeldungen, fehlender Zugriff, Anbieterwechsel, Zwischenablage-Verweigerung und Hilfe im Browserlauf | Erfolgsrückmeldung bleibt Nutzeraussage, kein eigener Zugriffsnachweis |
| Premium, Startseite, FAQ, Desktop/Mobil | Öffentlicher Prüflauf einschließlich acht sichtbarer Premium-Karten und Originalmotiv | Endergebnis unten; keine Layout-/CSS-Korrektur |
| Persönliche WhatsApp-Hilfe | Kontextlink wird auf Aufgabe/Plattform und fehlende Aufgabeninhalte geprüft | Kein Versand oder Kontakt zu Dritten |
| Veröffentlichung | Begrenzter Modus im bestehenden Uploader und Workflow-Entwurf, zwölf Schutz-/Integrationstests | Tatsächliche SFTP-PHP-Basis und echter Rollback noch nicht nachgewiesen; kein Live-Release |
| AdminMonkey/Actions/PR #66 | Aktuelle Workflowquellen, Run-/Job-/Importbelege und PR-Zustand geprüft | Detaillierte Lern- und Datenbankbelege privat; kein Parallelzyklus |
| Innovation/one.control | Bisherigen Funktionsentwurf durch begrenzbaren Veröffentlichungsweg konkret weitergebracht | Interne Folgeaufgaben unten, keine zusätzlichen Worker oder Automationen |

## Innovationsentscheidung und nächste one.control-Aufgaben

Kundennutzen: Die geprüfte Kontrolle über versehentlich eingegebene Aufgabenangaben soll auslieferbar werden, ohne unbeteiligte Premium-Inhalte anzutasten. Neue Fähigkeiten ohne gesicherten Veröffentlichungsweg hätten heute weniger Nutzen.

Verworfen: pauschaler Vollupload trotz Premium-Abweichung; stilles Akzeptieren einer neuen Serverbasis; Überschreiben fremder Änderungen beim Rollback; Verteilen derselben Änderung über einen zusätzlichen Deploymentdienst. Kein neues Abo oder kostenpflichtiger Aufruf nötig.

Nächste Schritte im bestehenden Weg: tatsächliche drei SFTP-Zieldateien zunächst lesend mit den Baselinekandidaten vergleichen; bei Abweichung nur untersuchen und nicht automatisch akzeptieren. Den begrenzten Release vor Produktion mit echter Sicherung/Rollback prüfen, Dialogversion und Prüferwartung gemeinsam anheben und danach die neue Löschfunktion auf den normalen Desktop-/Mobil-Live-Seiten abnehmen. Vollständige UI-Abnahme bleibt von der einzelnen Funktion getrennt. Unabhängig bewertete synthetische AdminMonkey-Antworten mit Quellenbeleg bleiben die fachliche Priorität; weitere Quelldokumente ersetzen sie nicht.

Desktop- und Mobil-Startseiten aus dem heutigen öffentlichen Browserartefakt zusätzlich visuell gesichtet. JSON-Prüfberichte bleiben getrennt von den simulierten SFTP-Integrationstests.

## Konkreter Veröffentlichungsblocker

Die tatsächliche vollständige Live-PHP-Datei ist über den heute benutzten Leseweg nicht nachgewiesen; öffentliche Inline-Skripte ersetzen diesen Beleg nicht. Die SFTP-Zugangsdaten liegen im bestehenden Release-Workflow, der im Produktivstand weiterhin den breiten Upload ausführt. Der Entwurfsbranch wurde nicht in main übernommen und dieser Release nicht gestartet. Erst der reale Zielabgleich mit geprüfter Sicherung/Rollback kann die Produktionsfreigabe des neuen Modus tragen. Keine Zugangsdaten ausgelesen, keine Rechte erweitert und kein alternativer Schreibweg eingerichtet.

## Grenzen

Keine Anmeldungen in Besucherkonten, keine privaten Mandanten-/Postfachdaten, keine tatsächlichen Kontolesetests. Keine Mikrofonaufnahme, kein physischer Hörtest oder Geräte-Funktionstest auf Samsung/iPhone. Kein WhatsApp-/Mailversand. Nur die bestehenden öffentlichen Webseiten wurden gelesen; keine anderen Websites, Hostingkonfigurationen, Benutzerrechte oder Automationen geändert. Interne Lernzyklen sind keine offiziellen Microsoft-Zertifizierungen.
