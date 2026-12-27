# Event times are the Family's local time

**Events** are saved as a local date and time, not converted to UTC as Laravel apps usually do. A lesson at 16:00 every Wednesday must stay at 16:00 when the clocks change, and a UTC time would move it by an hour. "Today" and "now" are worked out in the **Family**'s time zone, never the server's.

## Consequences

- Changing the Family's time zone does not move any Event: 16:00 stays 16:00.
- An Event cannot have a time zone of its own.
- A future calendar feed must send the Family's time zone with each Event.
- Moments that really happened, such as when an **Invite** expires or a **Chore** was ticked, are still saved in UTC.
