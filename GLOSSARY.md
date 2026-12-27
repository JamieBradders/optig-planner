# OptiGo Planner

OptiGo Planner is a self-hosted planner for one family: a shared calendar, chores, lists and countdowns.

## Language

### Family and people

**Family**:
The one household an installation belongs to. Its time zone decides what "today" means.
_Avoid_: Household, team, workspace, group

**Person**:
Someone in the **Family**, with a name, a **Role** and a colour. A Person may have no **Account**.
_Avoid_: Member, user, profile

**Account**:
What a **Person** signs in with. Children never have one, and an invited Person has none until they accept.
_Avoid_: User (when meaning a Person), login

**Role**:
What a **Person** is allowed to do: _Adult_, _Teenager_ or _Child_. It describes permission, not age.
_Avoid_: Permission level, admin, parent

**Invite**:
A pending offer for a **Person** already in the **Family** to create their **Account**. It works once and expires.
_Avoid_: Invitation, join request

**Removed person**:
Someone who has left the **Family** but is still named on past **Events** and **Chores**. They cannot be restored.
_Avoid_: Deleted user, archived person

### Calendar

**Event**:
Something in the calendar on one or more days, either at set times or all day.
_Avoid_: Appointment, entry, booking

**Everyone**:
The whole **Family** as it is at the time, including any **Person** added later. It is not a list of the people chosen.
_Avoid_: All, all members

**Repeating event**:
An **Event** that happens every week or every year, with an optional last date.
_Avoid_: Recurring event, series

**Occurrence**:
One dated instance of a **Repeating event**. In the app it is called "just this one".
_Avoid_: Instance, exception

### Chores

**Chore**:
A job that is due on chosen days of the week and belongs to one or more people.
_Avoid_: Task (that is OptiGo Tasks), job, routine

**Turn**:
A due day, or a whole week, for which one **Person** is responsible for a shared **Chore**.
_Avoid_: Rotation, shift, assignment

**Needs someone**:
The state of a **Chore** that has nobody left to do it.
_Avoid_: Unassigned, orphaned

### Lists

**List**:
A set of items the **Family** shares: _Groceries_, _To-dos_, or an **Own list**.
_Avoid_: Board, checklist

**Own list**:
A plain **List** the **Family** made and named itself. Everyone who signs in can see it, so it is not private.
_Avoid_: Custom list, personal list

**To-do**:
An item in the To-dos **List**, done once. It may have a **Person** and a due date.
_Avoid_: Task, chore (a **Chore** comes round again)

**Aisle**:
The part of the shop a grocery item is found in, used to group Groceries.
_Avoid_: Category, section, department
