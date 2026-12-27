# Changing a Chore never changes its past

What was due on a past day, and whose **Turn** it was, stays as it was when a **Chore** is changed or deleted, or when a **Person** is removed. We work out due days from a Chore's schedule instead of saving a row for each day, so each version of the schedule must be kept with the dates it applied to. Overwriting the schedule would be simpler, but it would quietly remove missed chores and change old totals.

## Considered Options

- **Keep one schedule and save only the ticks**: simplest, but past days that were missed would follow the new schedule.
- **Save a row for every due day in advance**: keeps history, but needs a scheduled job and has to be rebuilt after every change.

## Consequences

- A change applies from today, or from the next due day if today's is already ticked.
- A Chore is never due before the day it was added.
- Deleting a Chore ends it. Its past days remain.
