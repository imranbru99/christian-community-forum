# Parishforum

Parishforum keeps a thread, the ministry it belongs to, and whether a moderator has closed the conversation.

![List in Parishforum](docs/screenshots/list.svg)

![Form in Parishforum](docs/screenshots/form.svg)

![Pocket view of Parishforum](docs/screenshots/pocket.svg)

Parishforum is a Christianity desk for **Christian Community Forum**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Forum** and **Households**.

## Why it exists now

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Parishforum, that week is not a banner. You open **Forum** and write **Thread** while the date is still true. Parishforum keeps a thread, the ministry it belongs to, and whether a moderator has closed the conversation.

## Pictures

The three pictures are this product. The list shows saved forum rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Thread | `thread_title` | string | written by the steward |
| Opened | `opened_on` | date | written by the steward |
| Ministry | `ministry` | string | written by the steward |
| Author | `author_name` | string | written by the steward |
| Closed | `closed` | bool | written by the steward |
| Replies | `replies` | int | written by the steward |
| Moderator note | `moderator_note` | text | written by the steward |

**Thread.** On the Forum form this is the string a steward fills for Parishforum. A saved example from the seeder looks like: Thread 1.

**Opened.** On the Forum form this is the date a steward fills for Parishforum. A saved example from the seeder looks like: 2026-12-02.

**Ministry.** On the Forum form this is the string a steward fills for Parishforum. A saved example from the seeder looks like: Ministry 1.

**Author.** On the Forum form this is the string a steward fills for Parishforum. A saved example from the seeder looks like: Author 1.

**Closed.** On the Forum form this is the bool a steward fills for Parishforum. A saved example from the seeder looks like: yes.

**Replies.** On the Forum form this is the int a steward fills for Parishforum. A saved example from the seeder looks like: 3.

**Moderator note.** On the Forum form this is the text a steward fills for Parishforum. A saved example from the seeder looks like: Notes for moderator note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Thread | Opened | Ministry | Author | Closed | Replies | Moderator note |
| --- | --- | --- | --- | --- | --- | --- |
| Thread 1 | 2026-12-02 | Ministry 1 | Author 1 | yes | 3 | Notes for moderator note on record 1. |
| Thread 2 | 2026-12-03 | Ministry 2 | Author 2 | no | 7 | Notes for moderator note on record 2. |
| Thread 3 | 2026-12-04 | Ministry 3 | Author 3 | yes | 11 | Notes for moderator note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Forum can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts forum rows and households.
3. Open **Forum**. Edit a seeded row or create one.
4. Fill Thread, Opened, Ministry, Author, Closed, Replies, Moderator note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Parishforum does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `forum_threads` when a household asks for its own copy.
- Remind stewards the day before a dated **Opened** falls due.
- Let two people edit the same Parishforum row without overwriting each other’s last note.
- Keep a weekly digest that lists open forum rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

