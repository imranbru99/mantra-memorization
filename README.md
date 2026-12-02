# Japacount

Japacount sets a mantra to learn by heart, the day you recited it cleanly, and the teacher who heard it.

![List in Japacount](docs/screenshots/list.svg)

![Form in Japacount](docs/screenshots/form.svg)

![Pocket view of Japacount](docs/screenshots/pocket.svg)

Japacount is a Hinduism desk for **Mantra Memorization**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Memory** and **Families**.

## December 2026

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Japacount, that week is not a banner. You open **Memory** and write **Mantra** while the date is still true. Japacount sets a mantra to learn by heart, the day you recited it cleanly, and the teacher who heard it.

## How it looks

The three pictures are this product. The list shows saved memory rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Mantra | `mantra_name` | string | written by the steward |
| Recited clean | `clean_on` | date | written by the steward |
| Teacher | `teacher_name` | string | written by the steward |
| Attempts | `attempts` | int | written by the steward |
| Clean | `clean` | bool | written by the steward |
| Target count | `count_target` | int | written by the steward |
| Where you stumbled | `stumble` | text | written by the steward |

**Mantra.** On the Memory form this is the string a steward fills for Japacount. A saved example from the seeder looks like: Mantra 1.

**Recited clean.** On the Memory form this is the date a steward fills for Japacount. A saved example from the seeder looks like: 2026-12-02.

**Teacher.** On the Memory form this is the string a steward fills for Japacount. A saved example from the seeder looks like: Teacher 1.

**Attempts.** On the Memory form this is the int a steward fills for Japacount. A saved example from the seeder looks like: 3.

**Clean.** On the Memory form this is the bool a steward fills for Japacount. A saved example from the seeder looks like: yes.

**Target count.** On the Memory form this is the int a steward fills for Japacount. A saved example from the seeder looks like: 3.

**Where you stumbled.** On the Memory form this is the text a steward fills for Japacount. A saved example from the seeder looks like: Notes for where you stumbled on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Mantra | Recited clean | Teacher | Attempts | Clean | Target count | Where you stumbled |
| --- | --- | --- | --- | --- | --- | --- |
| Mantra 1 | 2026-12-02 | Teacher 1 | 3 | yes | 3 | Notes for where you stumbled on record 1. |
| Mantra 2 | 2026-12-03 | Teacher 2 | 7 | no | 7 | Notes for where you stumbled on record 2. |
| Mantra 3 | 2026-12-04 | Teacher 3 | 11 | yes | 11 | Notes for where you stumbled on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Memory can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts memory rows and families.
3. Open **Memory**. Edit a seeded row or create one.
4. Fill Mantra, Recited clean, Teacher, Attempts, Clean, Target count, Where you stumbled.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Japacount does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `japa_packs` when a household asks for its own copy.
- Remind stewards the day before a dated **Recited clean** falls due.
- Let two people edit the same Japacount row without overwriting each other’s last note.
- Keep a weekly digest that lists open memory rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

