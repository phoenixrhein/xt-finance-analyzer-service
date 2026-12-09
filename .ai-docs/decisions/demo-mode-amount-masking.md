# Entscheidung: Maskierung von Geldbeträgen im Demomodus

**Status:** Umgesetzt

## Entscheidung

Der Demomodus wird zentral durch `DemoModeService` bestimmt. Er ist aktiv, wenn `FIN_DEMO_MODE=true` gesetzt ist oder ein von `FinCommand` abgeleiteter CLI-Aufruf die Option `--demo` erhält.

Geldbeträge werden unmittelbar vor der CLI-Ausgabe einheitlich als `###,## €` dargestellt. Die Maskierung betrifft keine Datenbankinhalte oder Berechnungen und gilt nicht für Texte, Daten, Kategorien, IBANs oder Kommentare. `SimpleReport` bleibt als Legacy-Command ausgenommen.

## Begründung

Die zentrale Entscheidung über den Modus vermeidet voneinander abweichende Maskierungsregeln. Die Formatierungsstellen ersetzen die Beträge vor der Ausgabe, ohne die interne Verarbeitung oder gespeicherte Werte zu verändern.
