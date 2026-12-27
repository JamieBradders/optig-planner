## OptiGo Planner

A self-hosted family planner. One server holds one family.

- **Before any UI work**, read `docs/design/DESIGN.md` and `docs/design/TASKS-DESIGN.md`. Where they disagree, `DESIGN.md`
  wins. If a rule and a picture in `docs/design/screens` disagree, follow the picture, except
  for "Added after the screens" in `DESIGN.md`.
- **`docs/spec.md` wins** over the brief. Use the words in `GLOSSARY.md`, and read `docs/adr/` before changing how
  people, chores or event times are stored.
- **Before starting a feature**, read its step in `docs/design/BRIEF.md`. If `docs/design/TECH.md` exists, read that too.
- Build phones first at 390px, then desktop at 1440px, and compare both with the pictures.
- Don't paste from the HTML files in `docs/design/screens`. They're only for reading sizes and wording.

### Always true

- **No public registration.** The first visit creates the owner's account. After that, an invite is the only way in.
- **Check permissions on the server** with policies. Hiding a button isn't enough.
- **The app must work without email.** Anything that sends an email also offers a link to copy.
- **No outside services.** Host the fonts with the app, for example from the Fontsource npm packages.
- **There's always one adult who can sign in.**
- A person isn't a user. Children never have an account.
- Work out "today" in the family's time zone, not the server's.
- Light theme only. Sentence case. No monospaced type and no uppercase labels.
- If the design doesn't cover something, ask. Don't invent it.
