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

## Setting up email

Email is optional. Planner uses it for invites and password reset links. Without it, an adult can copy an invite's link and send it themselves.

Any provider that offers SMTP works:

| Setting             | Postmark                     | Resend                       | Other providers                   |
| ------------------- | ---------------------------- | ---------------------------- | --------------------------------- |
| `MAIL_HOST`         | `smtp.postmarkapp.com`       | `smtp.resend.com`            | Such as `smtp.fastmail.com`       |
| `MAIL_PORT`         | `587`                        | `587`                        | Usually `587`, sometimes `465`    |
| `MAIL_USERNAME`     | Your server API token        | `resend`                     | Usually your email address        |
| `MAIL_PASSWORD`     | The same server API token    | Your API key                 | Your password, or an app password |
| `MAIL_FROM_ADDRESS` | An address you can send from | An address you can send from | Usually your email address        |

If you can, use a key that can only send email, or an app password.

Add the settings to `.env`, with single quotes around the username and password in case they contain special characters:

```sh
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME='you@example.com'
MAIL_PASSWORD='your password or API key'
MAIL_FROM_ADDRESS=planner@example.com
```

Emails come from "OptiGo Planner" unless you change `MAIL_FROM_NAME`.

### Check that it works

Email turns on once both `MAIL_HOST` and `MAIL_FROM_ADDRESS` are set. If only one is, `php artisan app:check-email-settings` writes which one is missing to the log. `composer dev` runs it for you.

Then invite someone from the Family page. Planner says whether the email was sent. If it wasn't, the log in `storage/logs` says why.

Planner never sends a password over an unencrypted connection to another machine, and it refuses mail servers with a self-signed certificate.

## Licence

[AGPL-3.0](LICENSE)
