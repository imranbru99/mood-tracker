# Moodmark

Moodmark saves a mood word, a score, the hour, and what was going on.

![List of Mood Tracker records in Moodmark](docs/screenshots/list.svg)

![New Mood form in Moodmark](docs/screenshots/form.svg)

![Pocket view of Moodmark](docs/screenshots/pocket.svg)

Moodmark is the Mood Tracker for a person in Edinburgh. The only working list in the admin is **Mood**. Records live in `mood_marks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Moodmark when they need mood written down before the day moves on. Moodmark saves a mood word, a score, the hour, and what was going on. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Mood, and add a row. Each row is one mood tracker entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Moodmark screens, not a shared mock. The list shows saved rows. The form shows a new mood entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Mood, Score, Hour, What was going on.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Mood | `mood` | string | free value |
| Score | `score` | int | free value |
| Hour | `at_hour` | int | free value |
| What was going on | `context` | text | free value |

- **Mood** (`mood`) is the string a person fills when they are working in Moodmark. On the Mood screen it is not optional decoration. Example: Mood 1.
- **Score** (`score`) is the int a person fills when they are working in Moodmark. On the Mood screen it is not optional decoration. Example: 3.
- **Hour** (`at_hour`) is the int a person fills when they are working in Moodmark. On the Mood screen it is not optional decoration. Example: 3.
- **What was going on** (`context`) is the text a person fills when they are working in Moodmark. On the Mood screen it is not optional decoration. Example: Notes for what was going on on record 1..

## Three saved records

| Mood | Score | Hour | What was going on |
| --- | --- | --- | --- |
| Mood 1 | 3 | 3 | Notes for what was going on on record 1. |
| Mood 2 | 7 | 7 | Notes for what was going on on record 2. |
| Mood 3 | 11 | 11 | Notes for what was going on on record 3. |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many mood rows exist.
3. Open **Mood**.
4. Create a row. Start with **Mood**.
5. Fill Score, Hour, What was going on.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Moodmark does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on mood tracker.

## What ships next

- Export the `mood_marks` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Score** falls due.
- Let two people share one Moodmark login without overwriting each other's last edit.
- Add a quiet weekly email that lists open mood rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

