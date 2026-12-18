# Overdrachtsformulier – Afvalzorg

## 1. Huidige status

Het project **Afvalzorg** is gedeeltelijk afgerond. De bestaande functionaliteiten zijn terug te vinden in de code. Meer informatie over het project en de installatie staat in de `README.md`.

## 2. Afgeronde werkzaamheden

De volgende onderdelen zijn gerealiseerd:

- [x] Registratie en inloggen.
- [x] Verschillende gebruikersrollen.
- [x] Locaties selecteren.
- [x] Veiligheidsinstructies per locatie weergeven.
- [x] Databaseverbinding met PDO.

## 3. Nog uit te voeren werkzaamheden

De volgende werkzaamheden moeten nog worden uitgevoerd:

- [ ] Controleren of alle functionaliteiten correct werken.
- [ ] Eventuele fouten oplossen.
- [ ] Onvoltooide functionaliteiten verder ontwikkelen.

## 4. Bekende aandachtspunten

Houd bij het verder ontwikkelen rekening met de volgende punten:

- Controleer of de juiste veiligheidsinstructies bij de geselecteerde locatie worden weergegeven.
- Controleer of de gegevens correct worden opgeslagen in de tabel `check_logs`.
- **Databaseverbinding:** Het project draait op een server die beschikbaar blijft tot het einde van het jaar. Daarna moet de PDO-databaseverbinding worden aangepast naar de nieuwe server of databaseomgeving. Controleer hierbij ook de databasegegevens, zoals de host, databasenaam, gebruikersnaam en wachtwoord.

## 5. Overdracht aan de volgende ontwikkelaar

De volgende ontwikkelaar kan verder werken vanuit de bestaande code.

### Aanbevolen stappen

1. Lees eerst de `README.md` voor informatie over het project en de installatie.
2. Bekijk de bestaande code om inzicht te krijgen in de structuur.
3. Test de bestaande functionaliteiten.
4. Pak de openstaande werkzaamheden op en los eventuele problemen op.
5. Pas na het einde van het jaar de PDO-databaseverbinding aan naar de nieuwe server of databaseomgeving.