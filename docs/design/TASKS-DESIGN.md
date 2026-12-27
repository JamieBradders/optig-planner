---
version: alpha
revision: 0.2.0
theme: light
name: OptiGo Tasks
description: A calm, compact task manager. White page, soft grey sidebar, small type, hairlines, and colour only in small labels.
colors:
  'text': '#242422'
  'text-muted': '#696864'
  'text-separator': '#A3A29D'
  'text-inverse': '#FFFFFF'
  'canvas': '#FFFFFF'
  'sidebar': '#F7F7F5'
  'sidebar-current': '#EBEBE8'
  'panel': '#F8F8F6'
  'card-hovered': '#FCFCFB'
  'hover-tint': 'rgba(36, 36, 34, 0.06)'
  'line': '#EAEAE7'
  'field-border': '#DCDBD7'
  'checkbox-border': '#8F8E89'
  'primary': '#242422'
  'primary-hovered': '#42423F'
  'primary-idle': '#75746F'
  'focus': '#3B78C4'
  'danger': '#C0352B'
  'danger-text': '#B32F25'
  'late': '#B8322A'
  'soon': '#955800'
  'avatar-bg': '#E6E4DF'
  'avatar-text': '#45443F'
  'scrim': 'rgba(28, 28, 26, 0.42)'
status:
  backlog:     { pill: '#E7E6E2', text: '#55544F', dot: '#92918B', column: '#F8F8F6' }
  todo:        { pill: '#E8E1F1', text: '#59407A', dot: '#9A7CBF', column: '#FAF8FC' }
  in-progress: { pill: '#D9E7F5', text: '#24527E', dot: '#5490C8', column: '#F5F9FC' }
  done:        { pill: '#DBECDF', text: '#2A5B3D', dot: '#5E9F78', column: '#F5FAF6' }
  overdue:     { pill: '#FAE5E4', text: '#8A3230', dot: '#CF6A62' }
category:
  grey:   { bg: '#ECEBE8', text: '#55544F', dot: '#8E8D88' }
  red:    { bg: '#FAE5E4', text: '#8A3230', dot: '#D9574E' }
  orange: { bg: '#FAE7D9', text: '#85451A', dot: '#DE8240' }
  yellow: { bg: '#F9EFD2', text: '#6B5012', dot: '#D1A126' }
  green:  { bg: '#DFEEE3', text: '#2A5B3D', dot: '#5E9F78' }
  sky:    { bg: '#DDEDF8', text: '#1F557D', dot: '#4A9BD4' }
  purple: { bg: '#ECE5F4', text: '#59407A', dot: '#9A7CBF' }
  pink:   { bg: '#F9E4EE', text: '#8A2E5C', dot: '#D56A9F' }
project-icon:
  yellow: '#A8790F'
  red: '#B9564A'
  blue: '#3B78A8'
typography:
  'logo':          { fontFamily: 'DM Sans', fontSize: '17px', fontWeight: '700 for OptiGo., 400 for Tasks', letterSpacing: '-0.02em' }
  'title-page':    { fontFamily: 'Inter', fontSize: '34px', fontWeight: 700, lineHeight: 1.2, letterSpacing: '-0.03em' }
  'title-dialog':  { fontFamily: 'Inter', fontSize: '28px', fontWeight: 700, lineHeight: 1.25, letterSpacing: '-0.025em' }
  'title-board':   { fontFamily: 'Inter', fontSize: '22px', fontWeight: 600, lineHeight: 1.3, letterSpacing: '-0.02em' }
  'heading-prose': { fontFamily: 'Inter', fontSize: '19px', fontWeight: 600, lineHeight: 1.35, letterSpacing: '-0.015em' }
  'heading':       { fontFamily: 'Inter', fontSize: '14px', fontWeight: 600 }
  'prose-page':    { fontFamily: 'Inter', fontSize: '16px', fontWeight: 400, lineHeight: 1.65 }
  'prose':         { fontFamily: 'Inter', fontSize: '15px', fontWeight: 400, lineHeight: 1.65 }
  'body':          { fontFamily: 'Inter', fontSize: '14px', fontWeight: 400, lineHeight: 1.5 }
  'card-title':    { fontFamily: 'Inter', fontSize: '14px', fontWeight: 500, lineHeight: 1.45 }
  'pill':          { fontFamily: 'Inter', fontSize: '13px', fontWeight: 500 }
  'small':         { fontFamily: 'Inter', fontSize: '13px', fontWeight: 400 }
  'tag':           { fontFamily: 'Inter', fontSize: '12px', fontWeight: 500 }
  'meta':          { fontFamily: 'Inter', fontSize: '12px', fontWeight: 400 }
rounded:
  'tag': '4px'
  'control': '6px'
  'card': '7px'
  'field': '8px'
  'column': '10px'
  'dialog': '12px'
  'pill': '11px'
elevation:
  'card': '0 0 0 1px rgba(36,36,34,.08), 0 1px 2px rgba(36,36,34,.05)'
  'card-hovered': '0 0 0 1px rgba(36,36,34,.16), 0 2px 5px rgba(36,36,34,.07)'
  'dialog': '0 0 0 1px rgba(36,36,34,.06), 0 24px 60px -12px rgba(28,28,26,.35)'
  'menu': '0 0 0 1px rgba(36,36,34,.1), 0 8px 24px -6px rgba(28,28,26,.22)'
layout:
  'sidebar-width': '252px'
  'board-padding-inline': '32px'
  'board-column': 'min 224px, max 320px, equal widths, 12px gap'
  'dialog-width': '720px'
  'list-width': '680px'
  'article-width': '680px'
  'details-panel-width': '264px to 300px'
  'settings-width': '760px'
  'confirm-width': '420px'
---

# OptiGo Tasks DESIGN.md

The visual rules for the OptiGo Tasks app. Rules use MUST, SHOULD and MAY.

This is **not** the OptiGo website's design. The site is greyscale, single-column and uses mono labels.
The app shares its logo and its near-black primary button, and nothing else has to match.

Values above are exact. `tokens.css` holds the main ones as CSS variables. Category and project icon
colours are only listed here, because in the app they belong to users. The screens in `screens/`
show how they fit together. If the prose and a screen disagree, follow the screen.

## Principles

The app is for capable people who aren't necessarily developers. It should feel calm and obvious.

- **MUST** stay quiet: white page, soft grey sidebar, hairlines, small type.
- **MUST** use colour only for meaning: status, category, due date, project icon, focus.
- **MUST NOT** fill large areas with colour. Column tints are deliberately almost white.
- **MUST NOT** use a monospaced font or uppercase labels anywhere.
- **SHOULD** show fewer borders and boxes. Use space first, then a hairline, then a panel.

## Typography

- **Inter** for everything. **DM Sans** for the "OptiGo. Tasks" logo only.
- Load weights 400, 500, 600 and 700. Self-host both fonts, because people will self-host the app and
  shouldn't have to call a third-party font service.
- Body is 14px. 12px is the smallest size, except the initials in avatars (10px).
- Headings get tighter tracking as they get larger. Body text has none.
- **MUST** use sentence case. Names people typed keep their own capitals.

## Colour

- `text-muted` is the lightest colour allowed for text. `text-separator` is for the "/" in breadcrumbs.
- **Status** has four parts: a pill background, its text, a dot, and a column tint. Always show the
  status name with the dot. Colour alone is never enough.
- **Categories** are chosen by users. Keep whatever colours the app stores and map each to a soft
  background with dark text of the same hue, at 4.5:1 or better. The eight above are the pattern: the
  dot is for colour pickers, the other two for tags. If the app offers other colours, add matching sets.
- **Due dates:** `late` once the date has passed, `soon` for today and tomorrow, `text-muted` for later.
  Always pair the colour with words: "1 day late", "Today", "Tomorrow", "8 Jan".

## Components

### Buttons

Four kinds, all 32px high with a 6px radius (28px high inside a card):

- **Primary:** `primary` fill, white text, weight 500. One per area. If a button opens a form that has its
  own primary button, hide the first one while the form is open.
- **Quiet:** no fill or border, `hover-tint` on hover. The default for everything else.
- **Outlined:** quiet with a 1px `field-border` and weight 500, for a lone action at the end of a row.
- **Destructive:** quiet or outlined with `danger-text` first. The confirm step uses a `danger` fill.

### Fields

34px high, 1px `field-border`, 6px radius, white fill, 11px side padding. On focus the border and a 1px
ring turn `focus`. Every field has a label, visible or for screen readers. Errors are 13px in `danger-text`
below the field and say how to fix it.

### Tabs

For splitting one page into two to five parts. 40px high, weight 500, 24px apart, on a full-width
hairline. The current tab is `text` with a 2px `text` underline. The others are `text-muted`. A count can
follow the name in `meta`. Each tab **SHOULD** have its own address, so it can be linked and reloaded.

### Tables

No outer border, fill or stripes. Column names are `meta` at weight 500 in `text-muted`. Rows have 12px of
padding above and below and a hairline underneath. Actions go in one "…" menu at the right.

### Menus

A 32px quiet "…" button named for its row, such as "Actions for Sam Taylor". The menu is white with an 8px
radius, `menu` shadow and 4px of padding. Items are 32px high, with destructive ones last in
`danger-text`. It closes on Escape and when focus leaves.

### Confirming

Anything that can't be undone, or that affects other people, gets a small dialog: 420px wide, 12px radius,
24px of padding, over `scrim`. The title names the thing ("Delete Daily Tasks?") and one sentence says
what happens. Cancel is quiet and has focus first. The other button repeats the action's name on a
`danger` fill. Tasks keep their own confirmation in the dialog footer.

### Sidebar

252px, `sidebar` fill, hairline on its right. Rows are 32px high with a 16px icon and 6px radius. The
current row has a `sidebar-current` fill, weight 500 and `aria-current="page"`. Order: logo, Today,
Projects with a + button, then Repository, Documentation and the user at the bottom.

A project without its own icon shows its first letter in an 18px square: 4px radius, `avatar-bg` fill,
`avatar-text` at 10px and weight 600. Leave Today out until that page exists.

### Board column

`column` tint, 8px padding, 10px radius. It is **only as tall as its contents**, but the full height of
the board accepts a drop. The header is a status pill and a count. A quiet "New task" row in the
status text colour ends the column. An empty column shows just that row, with no "No tasks" box.

### Card

White, 7px radius, `card` shadow and no border. Top to bottom: task number (`meta`), title
(`card-title`), then a row with category, due date and the avatar at the far right. Leave out what a
task doesn't have. The whole card opens the task.

### New task

An inline card at the bottom of the column with one borderless field, "Add task" and "Cancel". Enter
adds it. Escape cancels.

### Task dialog

720px wide, 12px radius, `dialog` shadow over `scrim`, 72px from the top. In order:

1. A breadcrumb with project and task number, and a close button.
2. The title.
3. **Properties:** rows with a 16px icon and muted label (132px), then the value. No visible form
   fields. Status and due date show `hover-tint` on hover and open a menu or calendar when clicked.
4. A hairline, then Description with a quiet Edit button.
5. Comments, then the reply field.
6. A footer behind a hairline: who created it on the left, Delete task on the right.

**Editing the description** swaps the text for a field in the same place and at the same size. ⌘ Enter
or Ctrl Enter saves. An unsaved draft is kept if the dialog closes, and Edit becomes "Continue draft".

**Deleting** replaces the footer with "Delete this task? You can't undo this.", "Keep it" and
"Delete task".

### Settings pages

A breadcrumb at the top left, then a centred 760px column with a `title-dialog` size title and tabs. Show
controls when they're needed, not all at once.

- **Setting rows** (General): label at weight 500 with a 13px `text-muted` explanation on the left (up to
  280px), control on the right, 24px of padding and a hairline below. They stack when space runs out.
- **Saving:** Cancel and Save changes appear only after something has changed.
- **Warnings** appear only when they apply. Changing the task key shows its warning in `soon`.
- **Lists** (Members, Categories): one sentence and one primary button, then a table. The button opens a
  form above the table in a `panel` fill with a 10px radius.
- **Members:** 32px avatar, name and email, role, "…" menu. Pending invites are in the same table with a
  dashed avatar and when they expire. The owner has no menu.
- **Categories:** the tag as it looks on a card, its colour as a dot, name and menu, then the "…" menu.
  Renaming happens in the row.
- **Deleting a project** is the last row of General: plain text and an outlined destructive button. No red
  box or "Warning" heading.

### Reply field

One 8px-radius box holding a text area that grows, and a 30px send button with an up arrow. The button
is `primary-idle` while empty and `primary` once there is text. ⌘ Enter or Ctrl Enter sends.

### Avatar

A 22px circle with initials, 24px in the sidebar and 26px in comments.

### Pills and tags

A **pill** (fully rounded, with a dot) means status. A **tag** (4px radius, no dot) means category. Don't
mix them up.

### Icons

Lucide, 16px (14px for the clock on a card), stroke width about 1.35, in the text colour beside them. An icon-only button
**MUST** have an accessible name.

| Use | Lucide icon | Use | Lucide icon |
| --- | --- | --- | --- |
| Today, Status | CircleCheck | Due date | Calendar |
| Add | Plus | Due on a card | Clock |
| Sidebar | PanelLeft | Assignees | User |
| Categories | Tag | Edit | Pencil |
| Repository | Folder | Delete | Trash2 |
| Documentation | BookOpen | Close | X |
| Example project icons | Sun, House, Layers | Send | ArrowUp |
| More actions | Ellipsis | Opens a list | ChevronDown |

## Accessibility

- WCAG 2.2 AA is the minimum. Text **MUST** reach 4.5:1.
- Every control **MUST** show a 2px `focus` ring with a 1px offset. Fields turn their border `focus`.
- The dialog **MUST** trap focus, close on Escape and return focus to the card that opened it.
- Dragging **MUST NOT** be the only way to move a task. The status menu in the dialog does the same job.
- On phones, controls are at least 44px high.
- **MUST** respect `prefers-reduced-motion` if motion is added.

## Phone

One status at a time, chosen from a row of pills. The sidebar sits behind a menu button and "New task" is
fixed at the bottom. Card titles go up to 15px. The dialog hasn't been designed for phones: fill the
screen and keep the same order.

## Known gaps

| Gap | For now |
| --- | --- |
| No dark theme has been designed | Leave the app's existing dark values alone |
| `field-border` is faint (under 3:1 on white) | Always pair a field with a label. Darken it if people miss fields |
| Account settings and sign-in aren't designed | Follow Settings pages and the field and button rules |
| Assigning several people isn't shown | Overlap avatars, up to three, then "+2" |
