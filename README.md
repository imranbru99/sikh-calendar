# Nanakshahidesk

Nanakshahidesk pairs a civil date with the Nanakshahi month and any gurpurab your gurdwara has announced.

![List in Nanakshahidesk](docs/screenshots/list.svg)

![Form in Nanakshahidesk](docs/screenshots/form.svg)

![Pocket view of Nanakshahidesk](docs/screenshots/pocket.svg)

Nanakshahidesk is a Sikhism desk for **Sikh Calendar**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Calendar** and **Families**.

## December 2026

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Nanakshahidesk, that week is not a banner. You open **Calendar** and write **Day** while the date is still true. Nanakshahidesk pairs a civil date with the Nanakshahi month and any gurpurab your gurdwara has announced.

## How it looks

The three pictures are this product. The list shows saved calendar rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Day | `day_label` | string | written by the steward |
| Civil date | `civil_on` | date | written by the steward |
| Month | `nanakshahi_month` | select | cheth, vaisakh, jeth, harh, sawan, bhadon, assu, katik, maghar, poh, magh, phagun |
| Gurpurab | `gurpurab` | string | written by the steward |
| Gurdwara announced | `announced` | bool | written by the steward |
| Sangat | `sangat` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Day.** On the Calendar form this is the string a steward fills for Nanakshahidesk. A saved example from the seeder looks like: Day 1.

**Civil date.** On the Calendar form this is the date a steward fills for Nanakshahidesk. A saved example from the seeder looks like: 2026-12-02.

**Month.** On the Calendar form this is the select a steward fills for Nanakshahidesk. A saved example from the seeder looks like: cheth.

**Gurpurab.** On the Calendar form this is the string a steward fills for Nanakshahidesk. A saved example from the seeder looks like: Gurpurab 1.

**Gurdwara announced.** On the Calendar form this is the bool a steward fills for Nanakshahidesk. A saved example from the seeder looks like: yes.

**Sangat.** On the Calendar form this is the string a steward fills for Nanakshahidesk. A saved example from the seeder looks like: Sangat 1.

**Note.** On the Calendar form this is the text a steward fills for Nanakshahidesk. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Day | Civil date | Month | Gurpurab | Gurdwara announced | Sangat | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Day 1 | 2026-12-02 | cheth | Gurpurab 1 | yes | Sangat 1 | Notes for note on record 1. |
| Day 2 | 2026-12-03 | vaisakh | Gurpurab 2 | no | Sangat 2 | Notes for note on record 2. |
| Day 3 | 2026-12-04 | jeth | Gurpurab 3 | yes | Sangat 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Calendar can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts calendar rows and families.
3. Open **Calendar**. Edit a seeded row or create one.
4. Fill Day, Civil date, Month, Gurpurab, Gurdwara announced, Sangat, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Nanakshahidesk does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `nanakshahi_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Civil date** falls due.
- Let two people edit the same Nanakshahidesk row without overwriting each other’s last note.
- Keep a weekly digest that lists open calendar rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

