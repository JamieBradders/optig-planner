# OptiGo Planner

A family planner that you run on your own server. One installation holds one family.

> **Early development.** I'm building Planner in the open, and it isn't ready to use yet. Most features are missing, and anything may change without notice. Please don't rely on it for your family's plans.

## What it will do

- **Today:** what's on, whose turn it is and what's coming up, on one page.
- **Calendar:** shared events, with a colour for each person.
- **Chores:** jobs for one person, or for several who take turns.
- **Lists:** groceries, to-dos and lists of your own.
- **Family:** adults and teenagers sign in. Children appear in the plan without an account.

It's designed for phones first, and will work without email or any outside service.

## Where it's up to

You can set up a family, sign in, and see and add people. The other pages are still empty.

There's no release to install yet. Instructions for installing, updating and backing up will be here when there is.

## Running it for development

You'll need PHP 8.4, Composer and Node 22.

```sh
composer setup
composer dev
```

To fill it with the family from the design pictures, run this. It deletes everything in your development database first.

```sh
php artisan migrate:fresh --seed
```

Then sign in as `sam@example.com` (an adult) or `nora@example.com` (a teenager), with the password `password`.

To run the checks, install the test browser once, then:

```sh
npx playwright install chromium
composer ci:check
```

## Licence

[AGPL-3.0](LICENSE)
