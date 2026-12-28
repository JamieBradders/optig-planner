# OptiGo Planner: version 1

This spec says what version 1 does. It builds on the design folder (`BRIEF.md`, `DESIGN.md` and the screens) and wins where they disagree. Words in bold are defined in `GLOSSARY.md`, and the reasons for the larger decisions are in `docs/adr/`.

## Problem Statement

A busy family's plans are scattered across a paper calendar, several phones, group chats and one parent's memory. Nobody can see the whole day at once. Children miss chores, two people buy milk, and someone finds out about the dentist an hour beforehand.

Apps that bring this together usually need an account with a company that keeps the family's data, including its children's names, birthdays and movements. Families who run their own server have few options that everyone at home would be happy to use.

## Solution

OptiGo Planner is an open source planner that a family runs on its own server. One installation holds one **Family**. It brings together a shared calendar, **Chores** that people can take turns at, groceries, to-dos and countdowns, and a Today page that shows what matters now.

Each **Person** has a colour, so it's clear at a glance who something is for. Adults run everything, teenagers sign in and look after their own things, and children appear in the plan without needing an **Account**. It is designed for phones first, looks like OptiGo Tasks, and works without email or any outside service.

## User Stories

### Setting up

1. As the first person to open a new installation, I want to be taken to setup whichever address I open, so that I can't get lost.
2. As the first adult, I want to create my account with a name, email address and password, so that I control the installation.
3. As the first adult, I want setup to close for good once my account exists, so that nobody else can claim my server.
4. As the first adult, I want to name my family and choose its time zone and first day of the week, so that dates are right for us.
5. As the first adult, I want the time zone taken from my browser, so that I rarely need to change it.
6. As the first adult, I want to return to step 2 if I left setup halfway, so that I don't end up with a half-made family.
7. As the first adult, I want to add my family during setup or skip that step, so that I can start quickly.
8. As the first adult, I want invites to go out only when I press Finish, so that I can go back and correct mistakes.
9. As the first adult, I want a link to copy for each person I invited, so that I can send it however we normally talk.
10. As the person installing Planner, I want to be warned to finish setup straight away, so that a stranger can't get there first.

### Signing in and joining

11. As someone with an account, I want to sign in with my email address and password, so that I can see our plans.
12. As someone with an account, I want to sign in with a passkey, so that I don't have to type a password.
13. As someone with an account, I want passkeys offered only where they work, so that I don't press a button that fails.
14. As someone with an account, I want to protect my sign-in with two-factor codes, so that a stolen password isn't enough.
15. As an invited person, I want to open my link, check my name and choose a password, so that I can join in under a minute.
16. As an invited person, I want a clear message when my invite has expired or been used, so that I know to ask for another.
17. As a stranger, I want to be told to ask an adult for an invite, so that I understand why I can't sign up.
18. As someone who forgot their password, I want an emailed link when email is set up, so that I can get back in by myself.
19. As someone who forgot their password, I want to be told to ask an adult when email isn't set up, so that I'm not left waiting for a message.
20. As the only adult, I want to make a reset link on the server, so that I'm never locked out.
21. As someone who lost their two-factor device, I want whoever runs the server to turn it off for me, so that I can sign in again.

### Family

22. As an adult, I want to add a person with a name, role, colour and optional birthday, so that they appear in our plans.
23. As an adult, I want a free colour suggested for each new person, so that adding someone is quick.
24. As an adult, I want taken colours to show whose they are, so that no two people look the same.
25. As an adult, I want room for up to sixteen people, so that grandparents and step-families fit.
26. As an adult, I want to give someone events and chores before they accept their invite, so that I can plan straight away.
27. As an adult, I want to copy an invite link or send it again, so that a lost message doesn't matter.
28. As an adult, I want to change an invited person's email address and have the old link stop working, so that a typo is safe to fix.
29. As an adult, I want to copy a password reset link for someone, so that I can help without email.
30. As an adult, I want to change a child to a teenager and invite them, so that Planner grows with my children.
31. As an adult, I want to be asked before changing someone to a child, so that I don't delete their sign-in by accident.
32. As an adult, I want to remove someone without losing our history, so that past events and chores still make sense.
33. As an adult, I want Planner to refuse changes that would leave no adult able to sign in, so that we're never locked out.
34. As a teenager, I want to see the family but not change it, so that I know who everyone is.

### Calendar

35. As a family member, I want a month with a dot for each person who has something on, so that I can spot busy days on my phone.
36. As a family member, I want to choose a day and see its events, so that I know the details.
37. As a family member on a computer, I want a month and a week view, so that I can plan ahead.
38. As a family member, I want events that overlap shown side by side, so that I notice clashes.
39. As a family member, I want to filter the calendar to one person, so that I can see only their plans.
40. As a family member, I want to add an event with just a title, day, time and people, so that it takes seconds.
41. As a family member, I want to add an end time, repeat or details when I need them, so that the form stays short.
42. As a family member, I want to mark an event as all day, so that birthdays, days off and holidays don't need times.
43. As a family member, I want an event to last several days, so that a week's holiday is one event.
44. As a family member, I want an evening event to run past midnight, so that parties are shown properly.
45. As a family member, I want an event for Everyone to include people added later, so that Christmas Day is always right.
46. As a family member, I want events to repeat every week or year, so that I only enter them once.
47. As a family member, I want a repeating event to stop on a date, so that swimming lessons end with the term.
48. As a family member, I want to change or delete just one occurrence, so that a moved lesson doesn't affect the others.
49. As a family member, I want to change or delete every occurrence, so that a new lesson time takes one edit.
50. As a family member, I want 16:00 to stay 16:00 when the clocks change, so that the calendar can be trusted.
51. As a family member, I want birthdays to appear in the calendar by themselves, so that nobody types them twice.
52. As a teenager, I want to change events I'm part of or added, so that I can manage my own plans and fix my mistakes.
53. As a teenager, I want to open other people's events and see why I can't change them, so that I'm not confused.

### Chores

54. As an adult, I want to add a chore with a name, people and days, so that everyone knows what's expected.
55. As an adult, I want shortcuts for every day and weekdays, so that common chores are quick to add.
56. As an adult, I want people to take turns each time or each week, so that chores are shared fairly.
57. As an adult, I want to choose who goes first, so that the turns start where we agreed.
58. As a family member, I want turns to follow the calendar even when one is missed, so that I always know whose day it is.
59. As an adult, I want a tick to count for the person whose turn it was, whoever ticked it, so that turns stay simple.
60. As an adult, I want to tick chores for children, so that they get credit without an account.
61. As a teenager, I want to tick my own chores, so that I can show they're done.
62. As a teenager, I want to see other people's chores without being able to tick them, so that it's fair for everyone.
63. As a family member, I want to tick a chore I forgot yesterday but not one due tomorrow, so that the record is honest.
64. As a family member, I want to see "2 of 3" and "All done", so that progress feels good.
65. As an adult on a computer, I want a chart of the week, so that I can see everything in one place.
66. As an adult, I want past days to stay the same when I change or delete a chore, so that history can be trusted.
67. As an adult, I want chores that lost their person collected under "Needs someone", so that nothing is forgotten.

### Lists

68. As a family member, I want to add groceries one after another without losing my place, so that I can empty my head quickly.
69. As a family member, I want groceries grouped by aisle, so that I walk round the shop once.
70. As a family member, I want to correct an aisle and have it remembered, so that the list learns our shop.
71. As a family member, I want to add an amount to an item, so that we buy the right quantity.
72. As a family member in the shop, I want ticked items to move to "In the basket", so that I see what's left.
73. As a family member at home, I want to see items ticked within seconds, so that we don't buy things twice.
74. As a family member, I want to clear the basket and undo it, so that a slip doesn't lose the list.
75. As a family member, I want to give a to-do a person and a due date, so that it gets done in time.
76. As a family member, I want late and nearly due to-dos to stand out, so that I notice them.
77. As a family member, I want to make our own lists, so that packing and present ideas have a home.
78. As a family member, I want to rename or delete our own lists, so that old ones don't pile up.

### Today

79. As a family member, I want to see what's next and how long I have, so that I leave on time.
80. As a family member, I want today's events, chores, groceries and to-dos on one page, so that I only need to open one thing.
81. As a family member, I want my own chores open first, so that I can start ticking.
82. As a parent, I want to filter Today to one child, so that I can help them get ready.
83. As a family member on a computer, I want to choose another day in the week, so that I can check tomorrow.
84. As a family member, I want a countdown to birthdays, holidays and big days, so that we can look forward to them.
85. As a new family, I want each empty part to suggest one thing to add, so that I know where to begin.

### Settings and account

86. As an adult, I want to change the family's name, time zone and first day of the week, so that they stay right.
87. As someone with an account, I want to change my own name, email address and password, so that my details are up to date.
88. As someone with an account, I want to manage my passkeys and two-factor sign-in, so that my account is secure.
89. As someone with an account, I want to send myself a test email, so that I know email is working.

### Running it

90. As the person installing Planner, I want to start it with one Docker Compose file, so that I don't need to know Laravel.
91. As the person installing Planner, I want everything to work without email, so that I can set it up later or never.
92. As the person installing Planner, I want the database backed up before each update, so that a bad update doesn't lose our plans.
93. As an Umbrel owner, I want to install Planner from the OptiGo community store without editing files, so that it's as easy as any other app.
94. As a family member, I want to add Planner to my phone's home screen, so that it opens like an app.
95. As a family member who uses a screen reader or keyboard, I want every part of Planner to work for me, so that I'm not left out.
96. As a contributor, I want sample data that matches the design pictures, so that I can compare my work with them.

## Implementation Decisions

### Foundations

- Laravel's React starter kit without teams, using Inertia, React, shadcn/ui, Tailwind 4, Fortify and Wayfinder. SQLite is the database.
- Shared code is copied from OptiGo Tasks and adapted. There is no shared package.
- Public registration, email verification and the theme switcher are removed. Password reset, two-factor sign-in and passkeys are kept.
- Fonts are hosted with the app. Nothing is loaded from another service.
- The app is in English. Dates and times follow the browser's language.
- Each page asks the server for fresh data when it regains focus, and about every 15 seconds while visible. This never disturbs an open form or the add field. There are no websockets.
- When two people save the same thing, the last save wins. Saving something that was deleted gives a plain message. Changes that touch several records are saved together or not at all.
- An icon and a web app manifest let people add Planner to a home screen. There is no offline support.

### Data

- **One Family, and People separate from Accounts** (ADR 0001). A Person has a name, a **Role**, a colour, an optional birthday and an optional Account.
- **A Removed person is kept** without a colour, birthday or Account, so history can still name them.
- **An Invite** belongs to a Person and holds an email address, a token, an expiry, when it was used and who sent it. The token is stored as a hash to look it up, and encrypted so that an adult can copy the same link again.
- **An Event** has a title, details, first and last day, optional start and end times, an all-day setting, a repeat (never, weekly or yearly), an optional last repeat date and who added it. It is either for Everyone or for an ordered set of people.
- **An excluded date** marks an **Occurrence** that a **Repeating event** skips.
- **A Chore** has a title and one or more dated versions of its schedule. Each version holds the days, the people in turn order, how turns swap, and the dates it applied (ADR 0002).
- **A Chore tick** holds the chore, the date, whose turn it was and who ticked it. There is at most one for each chore and date.
- **A List** is Groceries, To-dos or an **Own list**. Groceries and To-dos always exist. Items have a title and, depending on the list, an amount, an **Aisle**, a person and a due date.
- **Aisle choices** remember the family's corrections by item name, ignoring capitals and extra spaces.

### Dates

- Event times are the Family's local date and time (ADR 0003). "Today" and "now" use the Family's time zone everywhere.
- Changing the time zone moves no events.
- Yearly events and birthdays on 29 February fall on 28 February in other years.
- A repeating event must be shorter than the gap between its repeats.

### Setup, accounts and roles

- While no account exists, every address leads to setup. Step 1 creates the account and signs the adult in. If two people submit at the same moment, only one succeeds.
- Until step 2 is saved, that adult is always returned to it, and then to step 3 until it is finished or skipped. Its invites are sent on Finish.
- Invites work once and expire after 7 days. Sending one again replaces the link and restarts the 7 days. Changing the email address does the same.
- Reset links work once, for an hour.
- Permissions are checked on the server for every request, following the table in `DESIGN.md`. A teenager may also change an event they added.
- At least one adult must have a working Account. An adult who has only been invited doesn't count. Nobody can remove themselves.
- Changing to child deletes the Account and ends its sessions, after confirmation. Changing from child asks for an email address and creates an Invite.
- Any adult can change another person's email address and copy their reset link. Two-factor sign-in still applies after a reset.
- A command on the server prints a reset link for an email address. A separate option turns off two-factor sign-in.
- Passkeys are offered only over HTTPS or on `localhost`, at the app's own address.

### Removing a person

- Their Account and any Invite are deleted, and their colour becomes free.
- Past events and chores keep their name, in grey.
- They come off current and future events they share. For a repeating event, past occurrences still name them.
- Future events that were only theirs stay, in grey, for an adult to change or delete.
- The others carry on taking turns. A chore with nobody left moves to **Needs someone**.
- To-dos that were theirs lose their person.
- They can't be restored. Adding them again creates a new Person.

### Calendar

- Choosing every person saves the event as **Everyone**. In a family of one, it stays as that person's.
- An event for some people takes the colour of the first one chosen. Everyone is green.
- Changing just one occurrence excludes its date and creates a separate one-off event. Changing every one updates the original, and moves excluded dates and the last repeat date by the same number of days if its day changed.
- Deleting just one occurrence only excludes its date.
- Birthdays are worked out from People and never stored as events.

### Chores

- Turns are worked out from the schedule, not stored in advance. "Each time" shares out the due dates in order. "Each week" gives each person a whole week, changing on the Family's first day of the week.
- A missed turn isn't carried over.
- Changing the people, days or swap setting starts a new version of the schedule, with the first person chosen taking the next due day. It applies from today, or from the next due day if today's is ticked.
- A chore isn't due before the day it was added. Deleting it ends it and keeps its past days.
- Past days can be ticked and unticked. Future days can't.
- Needs someone chores don't count towards the day's total, and only adults see them.

### Lists

- Aisles are a fixed set: Fruit and veg, Bakery, Meat and fish, Dairy and eggs, Frozen, Cupboard, Drinks, Household, and Other.
- A new grocery item uses the Family's remembered aisle, then the built-in English word list, then Other.
- The add field takes a name only. The edit form has name, amount and aisle.
- Ticked items stay until cleared. Clearing or deleting items happens at once and can be undone for about 10 seconds.
- Deleting an Own list asks first.
- Everyone who signs in can use, rename and delete lists.

### Today

- The people filter changes events, chores and to-dos. Groceries and Coming up stay the same. Choosing a person includes events for Everyone.
- The desktop week strip changes the day shown in the plan and chores. Next up appears only on the real today.
- Ticked items show only on the day they were ticked.
- Coming up shows the next three birthdays, or one-off and yearly all-day events for Everyone, within 90 days.
- Children and teenagers show the age they're turning. Adults don't.

### Email

- Email is optional, set through SMTP environment variables as in OptiGo Tasks, and on only when both a host and a from address are given.
- The app never says an email was sent when it wasn't. Anything that sends an email also offers a link to copy.
- "Forgot your password?" gives the same answer whether or not the address has an account.
- Anyone who signs in can send a test email, only to their own address.

### Release

- A Docker image for Intel and ARM is published from a version tag, after all checks pass. A Compose file runs it.
- The database is backed up before each update, and the three newest backups are kept.
- The app works behind an HTTPS proxy that the owner has named.
- The encryption key can come from Umbrel's seed. The Umbrel package goes in the existing OptiGo community store.
- The licence is AGPL-3.0. The README holds the documentation that the app links to, and warns people to finish setup straight away.

## Testing Decisions

- A good test checks what someone would notice: what a page contains, what was saved, and what was refused. It doesn't check which class did the work, so the code can be reorganised without breaking it.
- **The main seam is a request to the app.** Feature tests cover each feature's behaviour, its permissions for an adult, a teenager and a visitor, and its validation. The clock is set to a chosen moment.
- **Dates are tested where they go wrong:** just before and after midnight in a time zone different from the server's, when the clocks change, at the end of a year, and on 29 February.
- **Turn-taking and repeat dates also have small tests of their own.** They have many edge cases and take plain values in and out.
- **A few browser tests** cover the main journeys on a 390px phone and a 1440px desktop: setup, joining by invite, adding an event, ticking a chore and shopping from Groceries.
- **Accounts have the strictest tests:** registration is impossible after the first account, setup can't be reopened, two people can't both claim a server, an invite works once and stops after 7 days, there's always one adult who can sign in, and everything works without email.
- Each screen is compared by eye with its picture at both sizes.
- OptiGo Tasks has tests to follow for invites, email, simultaneous requests, account recovery, backups and the browser setup.
- Tests are written before the code they cover.

## Out of Scope

- **Planned for later:** a calendar feed for Google and Apple, reminders, offline use, fortnightly and monthly repeats, "this and all later ones", swapping a single turn, the wall display and the connection to OptiGo Tasks.
- **Not planned:** several families in one installation, more than sixteen people, restoring a Removed person, private lists, a dark theme, other languages, weather, meal plans, messages, rewards and points.
- **A setup code.** Until the first account exists, whoever opens the server first becomes its owner. This is a known gap, covered by a warning in the installation instructions.

## Further Notes

- The brief's build order still holds. Today comes last of the main features because it brings the others together.
- Publishing the image, updating the store and checking on a real Umbrel need the owner's accounts and device.
