# Finreport

Finreport saves a named report, the period, and the one number the owner asked for.

![List of Financial Reports records in Finreport](docs/screenshots/list.svg)

![New Reports form in Finreport](docs/screenshots/form.svg)

![Pocket view of Finreport](docs/screenshots/pocket.svg)

Finreport is the Financial Reports for a person in Lisbon. The only working list in the admin is **Reports**. Records live in `fin_reports`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Finreport when they need report written down before the day moves on. Finreport saves a named report, the period, and the one number the owner asked for. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Reports, and add a row. Each row is one financial reports entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Finreport screens, not a shared mock. The list shows saved rows. The form shows a new reports entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Report, Period, Headline number, Note.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Report | `name` | string | free value |
| Period | `period` | string | free value |
| Headline number | `headline` | decimal | free value |
| Note | `note` | text | free value |

- **Report** (`name`) is the string a person fills when they are working in Finreport. On the Reports screen it is not optional decoration. Example: Report 1.
- **Period** (`period`) is the string a person fills when they are working in Finreport. On the Reports screen it is not optional decoration. Example: Period 1.
- **Headline number** (`headline`) is the decimal a person fills when they are working in Finreport. On the Reports screen it is not optional decoration. Example: 18.50.
- **Note** (`note`) is the text a person fills when they are working in Finreport. On the Reports screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Report | Period | Headline number | Note |
| --- | --- | --- | --- |
| Report 1 | Period 1 | 18.50 | Notes for note on record 1. |
| Report 2 | Period 2 | 36.50 | Notes for note on record 2. |
| Report 3 | Period 3 | 54.50 | Notes for note on record 3. |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many reports rows exist.
3. Open **Reports**.
4. Create a row. Start with **Report**.
5. Fill Period, Headline number, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Finreport does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on financial reports.

## What ships next

- Export the `fin_reports` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Period** falls due.
- Let two people share one Finreport login without overwriting each other's last edit.
- Add a quiet weekly email that lists open reports rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

