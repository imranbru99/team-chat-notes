# Chatnote

Chatnote saves a decision that happened in chat so it does not vanish.

![List of Team Chat Notes records in Chatnote](docs/screenshots/list.svg)

![New Chat notes form in Chatnote](docs/screenshots/form.svg)

![Pocket view of Chatnote](docs/screenshots/pocket.svg)

Chatnote is the Team Chat Notes for a person in Medellin. The only working list in the admin is **Chat notes**. Records live in `team_chat_notes`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Chatnote when they need channel written down before the day moves on. Chatnote saves a decision that happened in chat so it does not vanish. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Chat notes, and add a row. Each row is one team chat notes entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Chatnote screens, not a shared mock. The list shows saved rows. The form shows a new chat notes entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Channel, Decision, Date, Who keeps it.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Channel | `channel` | string | free value |
| Decision | `decision` | text | free value |
| Date | `on_date` | date | free value |
| Who keeps it | `keeper` | string | free value |

- **Channel** (`channel`) is the string a person fills when they are working in Chatnote. On the Chat notes screen it is not optional decoration. Example: Channel 1.
- **Decision** (`decision`) is the text a person fills when they are working in Chatnote. On the Chat notes screen it is not optional decoration. Example: Notes for decision on record 1..
- **Date** (`on_date`) is the date a person fills when they are working in Chatnote. On the Chat notes screen it is not optional decoration. Example: 2026-12-02.
- **Who keeps it** (`keeper`) is the string a person fills when they are working in Chatnote. On the Chat notes screen it is not optional decoration. Example: Who keeps it 1.

## Three saved records

| Channel | Decision | Date | Who keeps it |
| --- | --- | --- | --- |
| Channel 1 | Notes for decision on record 1. | 2026-12-02 | Who keeps it 1 |
| Channel 2 | Notes for decision on record 2. | 2026-12-03 | Who keeps it 2 |
| Channel 3 | Notes for decision on record 3. | 2026-12-04 | Who keeps it 3 |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many chat notes rows exist.
3. Open **Chat notes**.
4. Create a row. Start with **Channel**.
5. Fill Decision, Date, Who keeps it.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Chatnote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on team chat notes.

## What ships next

- Export the `team_chat_notes` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **Decision** falls due.
- Let two people share one Chatnote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open chat notes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

