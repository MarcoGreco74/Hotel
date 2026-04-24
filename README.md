# Hotel Gestionale Light

Gestionale hotel leggero in PHP e MySQL/MariaDB. Il progetto copre un flusso essenziale di lavoro per una piccola struttura: prenotazioni, check-in, walk-in, camere in casa, addebiti e gestione degli stessi, pernottamenti BB e check-out.

## Funzionalita

- Login area amministrativa
- Inserimento e modifica prenotazioni
- Lista arrivi, partenze e prenotazioni future
- Check-in da prenotazione
- Walk-in con arrivo obbligatoriamente nella data corrente
- Gestione camere occupate
- Addebiti extra per camera
- Addebito giornaliero BB/pernottamento
- Storno BB e addebiti
- Trasferimento addebiti tra camere
- Check-out con riepilogo importi

## Requisiti

- PHP 8.1 o superiore
- MySQL/MariaDB
- Apache con mod_rewrite abilitato
- Estensione PHP PDO MySQL

## Installazione

1. Clona la repository nella document root del server web.
2. Crea un database MySQL/MariaDB, ad esempio `albergo`.
3. Importa lo schema:

```sql
SOURCE database/schema.sql;
```

4. Copia il file di configurazione esempio:

```text
config/connessione.example.php -> config/connessione.local.php
```

5. Modifica `config/connessione.local.php` con le credenziali del tuo database locale.
6. Apri l'applicazione dal browser, ad esempio:

```text
http://localhost/Hotel/
```

## Configurazione

Il file `config/connessione.php` non contiene credenziali reali. Carica prima `config/connessione.local.php`, che e ignorato da Git, oppure usa variabili d'ambiente:

- `DB_TYPE`
- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_CHARSET`
- `DB_USER`
- `DB_PASSWORD`

## Note Di Sicurezza

- Non pubblicare mai `config/connessione.local.php`.
- Non pubblicare dump SQL con dati reali di clienti, utenti o soggiorni.
- Prima di usare il progetto in produzione, aggiungere hardening su CSRF, ruoli, logging, password policy e gestione errori.

## Stato Del Progetto

Questa e una versione light/didattica di un PMS hotel. Non include funzioni avanzate come channel manager, calendario visuale completo, reportistica fiscale dettagliata, multi-struttura o integrazioni esterne.

## Licenza

Licenza da definire.
