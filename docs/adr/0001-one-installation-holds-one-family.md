# One installation holds one family, and a Person is not an Account

Planner is self-hosted for a single household, so an installation holds exactly one **Family** and there is no layer for switching between families. A **Person** is stored separately from the **Account** they may sign in with, because children never sign in and an invited Person can be given **Events** and **Chores** before they accept.

## Consequences

- Events, Chores and To-dos always refer to a Person, never to an Account.
- Deleting an Account, such as when someone's **Role** becomes Child, leaves the Person and their history alone.
- Hosting several families in one installation would mean scoping all data to a Family, so it should be a deliberate decision.
