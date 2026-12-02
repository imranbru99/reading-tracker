# Pagecount

Pagecount logs a book, the page you reached, and whether you finished.

![List of Reading Tracker records in Pagecount](docs/screenshots/list.svg)

![New Reading form in Pagecount](docs/screenshots/form.svg)

![Pocket view of Pagecount](docs/screenshots/pocket.svg)

Pagecount is the Reading Tracker for a person in Medellin. The only working list in the admin is **Reading**. Records live in `reading_logs`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Pagecount when they need book written down before the day moves on. Pagecount logs a book, the page you reached, and whether you finished. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Reading, and add a row. Each row is one reading tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Pagecount screens, not a shared mock. The list shows saved rows. The form shows a new reading entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Book, Page, Finished, Note.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Book | `book` | string | free value |
| Page | `page_now` | int | free value |
| Finished | `finished` | bool | free value |
| Note | `note` | text | free value |

- **Book** (`book`) is the string a person fills when they are working in Pagecount. On the Reading screen it is not optional decoration. Example: Book 1.
- **Page** (`page_now`) is the int a person fills when they are working in Pagecount. On the Reading screen it is not optional decoration. Example: 3.
- **Finished** (`finished`) is the bool a person fills when they are working in Pagecount. On the Reading screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Pagecount. On the Reading screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Book | Page | Finished | Note |
| --- | --- | --- | --- |
| Book 1 | 3 | yes | Notes for note on record 1. |
| Book 2 | 7 | no | Notes for note on record 2. |
| Book 3 | 11 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many reading rows exist.
3. Open **Reading**.
4. Create a row. Start with **Book**.
5. Fill Page, Finished, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Pagecount does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on reading tracker.

## Later

- Export the `reading_logs` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **Page** falls due.
- Let two people share one Pagecount login without overwriting each other's last edit.
- Add a quiet weekly email that lists open reading rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

