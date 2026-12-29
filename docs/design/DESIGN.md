---
version: alpha
revision: 0.3.0
theme: light
name: OptiGo Planner
description: A calm family planner. The OptiGo Tasks look, with one soft colour for each person.
extends: OptiGo Tasks/DESIGN.md
person-colour:
  sky:    { bg: '#DDEDF8', text: '#1F557D', dot: '#4A9BD4', soft: '#F3F9FD' }
  indigo: { bg: '#E3E6F8', text: '#3E4691', dot: '#7480D1', soft: '#F7F8FD' }
  purple: { bg: '#ECE5F4', text: '#59407A', dot: '#9A7CBF', soft: '#FAF8FC' }
  pink:   { bg: '#F9E4EE', text: '#8A2E5C', dot: '#D56A9F', soft: '#FDF6F9' }
  red:    { bg: '#FAE5E4', text: '#8A3230', dot: '#D9574E', soft: '#FDF7F6' }
  orange: { bg: '#FAE7D9', text: '#85451A', dot: '#DE8240', soft: '#FDF7F2' }
  yellow: { bg: '#F9EFD2', text: '#6B5012', dot: '#D1A126', soft: '#FDFAF0' }
  brown:  { bg: '#EEE5DC', text: '#6A4A2C', dot: '#A67C52', soft: '#FAF7F4' }
# Deep colours, for the ninth person onwards. `bg` and `dot` are the value here, `text` is white, `ink` is the value
# here, and `soft` and `track` are the `soft` and `bg` of the plain colour. See "Colour".
person-colour-deep:
  sky-deep: '#0A5F8F'
  indigo-deep: '#2B379B'
  purple-deep: '#5F2A94'
  pink-deep: '#A0195F'
  red-deep: '#9C1B1B'
  orange-deep: '#B34A0C'
  yellow-deep: '#7D6200'
  brown-deep: '#4A3222'
family-colour:
  green:  { bg: '#DFEEE3', text: '#2A5B3D', dot: '#5E9F78', soft: '#F5FAF6' }
list-icon:
  groceries: '#3E7F57'
  to-dos: '#A8790F'
  own-list: '#3B78A8'
layout:
  'list-width': '680px'
  'family-width': '760px'
  'dialog-width': '460px'
  'confirm-width': '420px'
  'setup-width': '384px'
  'week-hour': '48px'
  'month-cell': 'min 138px high'
---

# OptiGo Planner DESIGN.md

The visual and behaviour rules for OptiGo Planner. Rules use MUST, SHOULD and MAY.

Planner **extends `OptiGo Tasks/DESIGN.md`**. Fonts, neutral colours, buttons, fields, menus,
confirmations, icons, elevation and accessibility come from there. This file only covers what is new or
different. Where the two disagree, this one wins. In the app's repo, the Tasks file is
`docs/design/TASKS-DESIGN.md`.

Not used from Tasks: board columns, task cards, the task dialog, status colours and category tags.

**Canvas:** https://claude.ai/artifact/19PnMW9a1XjiTYCt4v7tdA. If this file and an approved screen
disagree, follow the screen, except for anything under "Added after the screens", which is newer.

Every screen on the canvas is approved. The one exception is "Adding an event" in the Today row: use the
Calendar's form instead.

## Added after the screens

Agreed after the pictures were drawn. Where a picture disagrees with this list, follow the list.

- **Passkeys** are included. See "Setup and sign-in".
- **Sixteen colours**, not eight. The colour picker has two rows of eight, with the deep colours below.
- **Events can last several days.** The form has an "End day" field beside "Ends", under "End time, repeat or details".
- **Repeating events can stop.** An "Until" date appears once Repeats is weekly or yearly.
- **Repeats and Until** also appear when editing, once "Every one" is chosen.
- **Whoever added an event** can change it. The note in `calendar-phone-teenager` becomes "Adults, people who are going
  and whoever added this can change it."
- **Coming up** includes one-off all-day events for Everyone, not only yearly ones.
- **Skipping step 3 of setup:** Finish reads "Skip for now" until someone is listed or typed. If nobody was invited, it opens
  Today instead of the last page.
- **Setup, sign-in, invites and passwords** share one look, not the one drawn: a white page with a narrow column (384px) in the
  middle, and the logo, a 20px title and a sentence centred above the form. There is no card, on phones or desktop.
- **The invite page** is titled "Join your family", not "Join the Taylor family". A family name can be anything, and "Join
  Bradley" reads wrongly.
- **Editing a grocery item** isn't drawn. Use the layout of `lists-phone-edit` with name, amount and aisle.

## Principles

- **MUST** feel like the same family of apps as Tasks: quiet, small type, hairlines.
- **MUST** work for someone who didn't install it. No server words outside setup and "Forgot your password?".
- **Colour means who.** Apart from focus, dates that are due and destructive actions, colour on a screen
  belongs to a person.
- **MUST** be designed for phones first. Every screen has a phone and a desktop layout.

## Colour

- Each person has one `person-colour`. Nobody shares one. A taken colour is faded, shows its owner's
  initial and can't be picked.
- There are sixteen: eight plain and a **deep** version of each. New people get a plain colour while one is free. A family
  can have up to sixteen people, and removing someone frees their colour.
- Someone who has been removed is neutral grey wherever their name still appears.
- `family-colour` green means the whole family. It is never offered to a person.
- The parts: `bg` for avatars, all-day events and week blocks, `text` on top of `bg`, `dot` for bars, dots and progress,
  `soft` for larger areas, `ink` for coloured text on `soft` or white, and `track` behind a progress bar. In a plain colour
  `ink` is the same as `text`, and `track` the same as `bg`. In a deep colour they differ, because `text` is white.
- Choosing every person makes an event for **Everyone**, which includes people added later. In a family of one, it stays
  that person's.
- An event for some of the family takes the colour of the first person on it. One for everyone is green.
- Colour alone is never enough. Always pair it with an initial, a name or an accessible label.
- The date you're looking at is a `primary` circle with white text. Today, when it isn't selected, is
  `#ECEBE8`.

## Shared parts

- **Avatar:** a circle in `bg` with the initial in `text`. If two people share a first letter, both use two
  letters. Someone whose invite is waiting has a dashed `dot` outline and no fill.
- **People filter:** "Everyone", then each person. On phones, 38px avatars with names below. On desktop,
  32px chips. One choice at a time.
- **Picking people in a form:** a two-column grid of tiles. A chosen tile has a `soft` fill, a `dot`
  outline and a tick.
- **Other choices** (roles, "Just this one", "Each week"): the same tile with a `primary` outline.
- **Panels** on Today and forms inside a page: `panel` fill, 10px radius.
- **Progress bar:** 5px high, `track` behind, `dot` fill, always with "2 of 3" beside it.
- **Forms** open in a 460px dialog on desktop and a sheet from the bottom on phones, with 16px top corners.
  Start short and reveal the rest when asked for.
- **Edit pencils** on rows are always visible on touch screens. With a mouse, they appear when the row is
  hovered or the pencil has focus.
- **Undo or confirm:** clearing or deleting list items happens at once and offers Undo. Everything else
  that can't be undone asks first, except renewing an invite. That happens at once, because the new link can simply be sent.

## Navigation

- **Phone:** five tabs along the bottom: Today, Calendar, Chores, Lists, Family. At least 52px high, with a
  12px label. The main action is a 44px `primary` "+" at the top right. Lists uses its add field instead.
- **Desktop:** the Tasks sidebar. Order: logo, Today, Calendar, Chores, Lists with a +, Family with a +,
  then Family settings, Documentation and the user.

## Screens

### Today

- **Phone order:** greeting and date, people filter, next event, the rest of today, chores, groceries,
  to-dos, coming up.
- **Desktop:** week strip, people filter and the day's plan on the left. Chores, groceries and to-dos on the
  right.
- **Next up** has a `soft` fill and says how long is left. Past events turn `text-muted`.
- **Chores** show everyone's progress and one person's list at a time.
- **Coming up** counts the days to the next three birthdays or all-day events for Everyone, within 90 days. Weekly events
  are left out. Children and teenagers show an age ("Theo turns 8"), and adults don't ("Priya's birthday").
- **The people filter** changes events, chores and to-dos, but not groceries or Coming up. Choosing a person also shows
  events for Everyone. It starts on Everyone, with your own chores open.
- **The desktop week strip** changes the day shown in the plan and chores. Next up appears only on the real today.
- **Ticked list items** appear here only on the day they were ticked.

### Calendar

- **Phone:** a month with a dot for each person who has something on, and the chosen day's events below.
- **Desktop month:** up to three events a day with the time underneath, then "2 more". A date opens its week.
- **Desktop week:** 48px an hour, 08:00 to 22:00 or wider if an event needs it. Overlapping events sit side by
  side. A 2px `primary` line marks the time now.
- **Opening an event** shows its details to read. Edit and Delete are below them.
- **Events over several days** run across those days as one bar in the month, and in the all-day row of the week. A timed
  event that passes midnight carries on in the next day's column.
- **Repeating events:** editing and deleting offer "Just this one" and "Every one". Editing starts on "Just
  this one".

### Chores

- A chore has a name, one or more people and the days it's due.
- **Taking turns:** with two or more people, they swap each time or each week. The first person chosen goes
  first.
- **Phone:** the chosen day, grouped by person. **Desktop day:** a `soft` column for each person.
  **Desktop week:** a chart with a tick box for each day it's due.
- Past days can still be ticked. Future days can't.
- Turns follow the calendar, even when one is missed. A tick counts for the person whose turn it was.
- Changing, deleting or handing on a chore never changes past days.
- When someone finishes, their count becomes "All done" with a tick.
- **Needs someone:** when a person is removed, chores that were only theirs move to a panel at the top, each
  with a Choose button. They don't count towards the day's total. Only adults see the panel.

### Lists

- **Groceries** are grouped by aisle. The app guesses the aisle and people can change it, which it remembers. The add field
  takes only a name. Amounts are added when editing. Ticked items move
  to "In the basket".
- **To-dos** may have one person and a due date. Due dates follow Tasks: `late`, `soon`, then muted.
- **Own lists** are plain and can be renamed or deleted. Groceries and To-dos can't.
- **Undo** is offered for about 10 seconds.
- The add field stays at the top and keeps its place after adding.

### Family

- A table on desktop with a "…" menu. On phones, rows that open the person. The phone screen also holds Your
  account, Family settings and Documentation.
- Each person has a name, role, colour and optional birthday, which appears in the calendar.
- Changing someone to a child asks first, then deletes their sign-in. Changing a child to a teenager or adult asks for an
  email address and creates an invite.
- Removing someone keeps their name on past events and chores. They come off future events they share. Future events that
  were only theirs stay, in grey, until an adult changes or deletes them. They can't be restored.
- People can't remove themselves. There **MUST** always be one adult who can sign in.

## What each role can do

| | Adult | Teenager | Child |
| --- | --- | --- | --- |
| Signs in | Yes | Yes | No |
| Events | All | Adds any. Changes or deletes only ones they're part of or added | None |
| Chores | Adds, changes, deletes and ticks any | Ticks their own | An adult ticks for them |
| Lists | All | All | None |
| People and settings | Yes | Can look, not change | None |

Leave out controls people can't use rather than showing them disabled. The exception is other people's tick
boxes, which stay visible. The server **MUST** enforce these rules too.

## Setup and sign-in

**There is no public registration.** The rule for the server:

1. While no account exists, every address leads to setup.
2. Creating the first account closes setup for good. That person is an adult.
3. After that, the only way to get an account is an invite from an adult.

- **Unfinished setup:** the account is made at step 1. Until step 2 is saved, that adult always returns to it, and
  then to step 3 until it is finished or skipped. Invites are sent on Finish, not as people are added.
- **Setup** has three steps: your account, your family (name, time zone, first day of the week), and who's in
  it. The last step can be skipped. It ends with a link to copy for each person invited.
- **Invites** work once and expire after 7 days. The email address is fixed by the invite. A used or expired
  one says so and offers sign-in.
- **Email may not be set up on the server.** Everything that sends an email **MUST** also offer a link to copy.
- **Forgot your password?** With email, send a link that works for an hour, and give the same answer whether or
  not the address has an account. Without it, tell people to ask an adult, who can copy a reset link from
  Family. An only adult resets it on the server, as described in the documentation.
- **Passkeys:** "Sign in with a passkey" is a secondary button below Sign in. Leave it out where passkeys can't work: they
  need HTTPS, or `localhost`, and the app's own address. People manage them in Your account, beside two-factor sign-in.
  Setup and invites always ask for a password.
- **Sign in** never offers sign-up. It says to ask an adult for an invite.
- **Layout:** a centred column on a white page, without a card. See "Added after the screens".
- Password fields have a Show button and no second "confirm" field. At least 8 characters.

## Words

- Plain and short, in sentence case. "Who's going?", not "Attendees".
- Dates as "Wednesday 23 December", times as "16:00". Follow the browser's language for both.
- Error messages say what to do: "Choose at least one person."

## Known gaps

| Gap | For now |
| --- | --- |
| Anyone who reaches a new server first could claim it | Left for later. Warn people in the installation instructions |
| Family settings and Your account aren't drawn | Agreed: follow Settings pages in the Tasks file |
| Passkeys and two-factor sign-in aren't drawn | Both are included. Copy how OptiGo Tasks does them, with the Planner look |
| Today for a teenager, and Today with nothing on it yet | Same layout. Leave out what they can't use |
| The shared wall display | Later, as its own screen |
| Connecting to OptiGo Tasks | Later. Planned once both apps are finished |
| "New event" on Today is shorter than the one in Calendar | Use the Calendar one everywhere |
| No dark theme has been designed | Light only |
