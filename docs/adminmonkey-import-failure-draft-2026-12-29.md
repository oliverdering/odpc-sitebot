# AdminMonkey: Fehlerbeleg als Entwurf, 29.12.2026

Masterlauf https://github.com/oliverdering/odpc-sitebot/actions/runs/52343958870 scheiterte am 28.12. beim Import mit HTTP 502. Crawl, Tests und Cache-Sicherung liefen zuvor durch; Snapshotveröffentlichung wurde korrekt übersprungen. Der temporäre Endpunkt wurde laut Log entfernt. Frühere Erfolgs-Snapshots sind kein aktueller Verbindungs- oder Wachstumsnachweis nach unterbrochenem Request.

Der nicht aktivierte Entwurf schreibt bei HTTP-Abbruch zusätzlich einen lokalen bereinigten Fehlerbeleg: Status, HTTP-Code, unbekannter Datenbankstand nach Requestabbruch und keine Snapshotbestätigung. Keine URLs, Secrets oder alten Datenbankzähler im Beleg. Die ursprüngliche Exception bleibt ein Fehler; die vorhandene Bereinigung bleibt unverändert. Kein automatischer Retry oder geänderter Zeitplan. Der vorherige Erfolgssnapshot wird nicht überschrieben.

Offline-Regressionsprüfungen prüfen Beleginhalt, unveränderte vorherige Snapshotbytes und fehlende Netzwerkaufrufe. Remoteabhängigkeiten sind ausdrücklich gestubbt. Dies ist kein getesteter Produktivimport oder Nachweis der Behebung des HTTP-502-Ursprungs. Beim ersten lokalen Test fehlte Paramiko; danach wurden die für diese Writer-Tests unnötigen Remoteabhängigkeiten gestubbt. Keine neue Installation oder kostenpflichtige API.

Veröffentlichungsblocker: Der vorhandene Importer erstellt und entfernt seinen temporären Endpunkt auf drol.odpc.de, außerhalb des hier exklusiv freigegebenen ai.odpc.de. Deshalb bleibt die Änderung auf einem Entwurfsbranch. Ein Main-Push des Importers würde den vorhandenen Master automatisch auslösen. Keine Main-Aktivierung und kein Ersatz-/Parallelzyklus. Der Entwurf erweitert keine Zugriffe und aktiviert keinen Workflow.

Automatischer Retry wurde verworfen: Nach einem Gatewayfehler kann ein Batch schon übernommen worden sein. Eindeutige Versionsschlüssel schützen vor Duplikaten, verlorene Antwortzähler könnten aber neue Dokumentversionen falsch ausweisen. Dafür wären zusätzliche Bestätigungs-/Zählbelege erforderlich. Keine Wiederholung bis grün und keine Behauptung von null Teilimporten.

Nächste Aufgabe: den vorhandenen Importweg innerhalb einer dafür freigegebenen Zuständigkeit separat untersuchen, dann kontrollierten Import mit aktuellem Datenbankbeleg bewerten. Der Entwurf ist durch Rücknahme der Code-/Testdateiänderungen reversibel. Kein Produktiv-Rollback nötig, weil er nicht aktiviert wurde.

Im selben Entwurfsbranch sichert der bestehende Master den bereinigten Fehlerbeleg bei fehlgeschlagenem Lauf als siebentägiges Actions-Artefakt. Ohne Belegdatei wird nichts hochgeladen. Der Upload enthält keine früheren Datenbankzähler, URLs oder Secrets. Auch dieser Workflow-Zusatz ist nicht auf main aktiviert.
