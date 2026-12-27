# Building OptiGo Planner

> `docs/spec.md` was agreed after this brief and wins where they disagree. The words used are defined in `GLOSSARY.md`,
> and the reasons for the bigger decisions are in `docs/adr/`.

OptiGo Planner is a self-hosted family planner: a shared calendar, chores, groceries, to-dos and countdowns.
It's a new app, built with Laravel and the Laravel React starter kit, like OptiGo Tasks.

## What's in this folder

| File | What it's for |
| --- | --- |
| `DESIGN.md` | Planner's own look and behaviour. **Read this first** |
| `TASKS-DESIGN.md` | The shared OptiGo look that Planner builds on. Where the two disagree, `DESIGN.md` wins |
| `tokens.css` | Colours, fonts and shadows, named for Tailwind 4 and shadcn/ui |
| `screens/` | A picture and a plain HTML copy of every screen. `screens/README.md` lists them |

The HTML copies are for reading exact sizes and wording. **Don't paste them into the app.** They have inline
styles and no behaviour. Build with the starter kit's components.

If a screen and the written rules disagree, follow the screen, except for "Added after the screens" in `DESIGN.md`. The names, dates and events are samples.

## Before writing any code

1. Check which versions the starter kit actually installed, and read its docs for those versions.
2. Write a plan covering every step below, the tables you'll create and anything unclear here.
3. Stop and wait for approval.

## Rules that must not bend

1. **No public registration.** While there's no account, every address leads to setup. Creating the first
   account closes setup for good. After that, an invite is the only way in.
   - Remove Fortify's registration feature, and every link and route reference to it in the frontend.
   - Creating the first account must be safe if two people submit at the same moment. Only one can win.
2. **Permissions are checked on the server** for every request, with Laravel policies. Hiding a button isn't
   enough. The table "What each role can do" in `DESIGN.md` is the list.
3. **Email is optional.** The app must be fully usable on a server that can't send any. Never require someone
   to verify their email address.
4. **No outside services.** Host the fonts with the app. No analytics, font services or weather.
5. **There's always one adult who can sign in.** Block anything that would break this, including role changes.
6. **Phones first.** Finish each screen at 390px before desktop. Controls are at least 44px high on phones.
7. **Accessibility:** WCAG 2.2 AA, as set out in `TASKS-DESIGN.md`.

## Suggested data

A starting point. Improve on it in your plan if you see a better way.

| Table | Notes |
| --- | --- |
| `families` | Name, time zone, first day of the week. One row |
| `people` | Name, role (adult, teenager, child), colour, birthday, and a link to a user that can be empty. Colour is unique. Keep people who were removed, without a colour |
| `users` | From the starter kit. Only people who sign in have one |
| `invites` | Person, email, token (hashed to look it up, and encrypted so it can be copied again), when it expires, when it was used, who sent it |
| `events` | Title, details, first and last day, start, end, all day, how it repeats, until when, whether it's for Everyone, who added it |
| `event_person` | Who's going, in order. The first person sets the colour |
| `event_exceptions` | The dates a repeating event skips |
| `chores` | Title. The schedule is kept in dated versions: days of the week, how turns swap, where the turns start from, and the dates it applied |
| `chore_person` | Who does it, in the order they take turns, for each version of the schedule |
| `chore_completions` | Chore, date, who it was for, who ticked it. Unique for each chore and date |
| `lists` | Name and kind: groceries, to-dos or own list |
| `aisle_choices` | The aisle the family chose for a grocery item, by name |
| `list_items` | Title, amount, aisle, person, due date, when it was ticked |

- **A person isn't a user.** Children never have an account, and someone invited has a person but no user yet.
- **Dates are the family's dates.** Work out "today" in the family's time zone, not the server's. Store event
  times as local date and time, so 16:00 stays 16:00 when the clocks change.
- **Birthdays** come from `people`. Don't copy them into `events`. Countdowns come from birthdays and all-day
  events for Everyone, one-off or yearly, such as Christmas Day. A 29 February birthday falls on 28 February in other years.

### Repeating events

- Repeats are never, weekly or yearly, with an optional last date. An event must be shorter than the gap between repeats.
- **Changing just this one** adds an exception for that date and creates a separate one-off event.
- **Changing every one** updates the original. If the day moved, move the whole series by the same number of
  days, exceptions included.
- **Deleting just this one** only adds an exception.

### Taking turns at a chore

- **Each time:** count the due dates in order from the starting point and share them out in turn.
- **Each week:** everyone has a whole week at a time, changing on the family's first day of the week.
- When the people, days or swap setting change, restart so the first person chosen has the next one due. The change applies
  from today, or from the next due day if today's is already ticked.
- A missed turn isn't carried over. A chore is never due before the day it was added.
- Past days keep the schedule they had, including the ones nobody ticked.
- Never rewrite who did a chore in the past. That's why completions record the person.
- If someone who takes turns is removed, the others carry on. If nobody is left, the chore "Needs someone".

## Build order

Stop after each step so it can be reviewed and committed. Write feature tests with each step.

1. **Look and layout.** Add the tokens and fonts. Restyle the shared components: button, field, checkbox,
   dialog, bottom sheet, menu, avatar, people filter and progress bar. Build the desktop sidebar and the phone
   tab bar.
   *Done when* an empty page looks right at 390px and 1440px.
2. **Setup, sign-in and invites.** The three setup steps, sign-in, forgotten password, accepting an invite and
   an expired one.
   *Done when* tests prove that registration is impossible after the first account, that setup can't be
   reopened, that an invite works once and stops after 7 days, and that everything works without email.
3. **Family.** People, roles, colours, birthdays, invites, reset links and removing someone.
4. **Calendar.** Month and week, events, repeats and exceptions.
5. **Chores.** Day and week, ticking, taking turns and "Needs someone".
6. **Lists.** Groceries with aisles, to-dos, own lists and undo.
7. **Today.** Last, because it brings the others together. Include a version with nothing planned yet.
8. **Family settings and Your account.** See below.
9. **Release.** Docker Compose, optional email over SMTP, backups before updates, a password reset command, installation
   instructions and the AGPL-3.0 licence, as in OptiGo Tasks. Then the Umbrel package.

## Screens without a picture

Follow the Settings pages section of `TASKS-DESIGN.md` and `screens/reference-tasks-settings.png`.

- **Family settings:** family name, time zone and first day of the week. Adults only.
- **Your account:** name, email address, password, two-factor sign-in, passkeys and signing out. Everyone who signs in has this, and can only
  change their own.

Neither needs tabs yet. Cancel and Save changes appear only after something changes.

Two more to work out from the rules in `DESIGN.md`:

- **Today for a teenager:** the same layout. They can tick only their own chores.
- **Today with nothing on it:** the same layout, with one short line and one action in each empty part, such
  as "Nothing planned today" and "Add event".

"New event" is the same form everywhere. Use `calendar-phone-new` on Today as well.

## Starter kit choices

- Choose the version **without teams**. A server holds one family.
- Turn off **registration** and **email verification**.
- Keep **password reset**, and let adults copy a reset link for someone else.
- Keep **passkeys** and **two-factor sign-in**. Neither is drawn, so copy how OptiGo Tasks does them, with the Planner
  look. Offer passkeys only where they can work.

## Don't build these

- A dark theme. Remove the starter kit's theme switcher and always use light.
- The shared wall display.
- The connection to OptiGo Tasks.
- Weather, meal plans, messages, rewards or points.
- A setup code. Until the first account exists, whoever opens the server first becomes its owner. That's a
  known gap, left for later on purpose. **Say so in the installation instructions**, and tell people to finish
  setup straight away.

If you need something this folder doesn't cover, ask. Don't invent it.
