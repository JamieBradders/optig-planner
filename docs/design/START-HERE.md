# Start here

Everything Claude Code needs to build OptiGo Planner is in this `docs/design/` folder.

## Set up

1. Create a new Laravel app with the **React starter kit**, **without teams**. Check that it runs, then commit it.
2. Put this `docs/design/` folder in the repo and commit that too.
3. If you've written down technical decisions elsewhere, such as in a `TECH.md`, add that file here as well.

## First prompt

Start Claude Code in **plan mode** and paste this:

```text
Read docs/design/BRIEF.md, docs/design/DESIGN.md, docs/design/TASKS-DESIGN.md and, if it exists,
docs/design/TECH.md. Then read docs/design/screens/README.md and look at every PNG in docs/design/screens.

Build this app following the steps in the brief. Where TECH.md and the brief disagree on
something technical, TECH.md wins.

Start with a plan covering every step, the database tables, and anything that's unclear.
As the first change, merge docs/design/CLAUDE-ADDITIONS.md into CLAUDE.md, creating it if there
isn't one and keeping anything already there.

Don't change any code until I approve the plan.
```

## For each step after that

Start a new session for each step, so earlier work doesn't crowd it out:

```text
Read docs/design/BRIEF.md and docs/design/DESIGN.md. We're on step 2 of the build order.
Look at the screens for this step in docs/design/screens, and at the code from earlier steps.
Plan it first. Once I approve, build it, write the tests, and compare the result with the
pictures at 390px and 1440px wide. Stop when this step is done.
```

Change the step number each time. Review and commit before moving on.

## What's here

| File | What it's for |
| --- | --- |
| `BRIEF.md` | What to build, in what order, and what to leave out |
| `DESIGN.md` | Planner's look and behaviour |
| `TASKS-DESIGN.md` | The shared OptiGo look that Planner builds on |
| `tokens.css` | Colours, fonts and shadows for Tailwind 4 and shadcn/ui |
| `CLAUDE-ADDITIONS.md` | Lines to merge into `CLAUDE.md` |
| `screens/` | A picture and a plain HTML copy of every screen |

## Before you start

- **Read `docs/spec.md` first.** It was agreed after the brief, and wins where they disagree.
- **Passkeys and two-factor sign-in are both kept.** Neither is drawn, so they follow OptiGo Tasks.
- **Finish setup straight after installing.** Until the first account exists, whoever opens the server first
  becomes its owner.
- **`tokens.css` hasn't been tried in a real build.** Look closely at the colours after step 1.
