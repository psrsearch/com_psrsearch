# Grading candidates

When you choose **Grade** on a survey, the plot viewer opens on the next candidate the system
picked for you. You judge it, and it advances to the next. This chapter explains what you're
looking at and how to record a grade.

## The two kinds of candidate

**Prepfold candidates** (folded-profile candidates) are the common case. The viewer shows four
diagnostic sub-plots, and a real pulsar leaves a characteristic signature in each:

1. **Profile** — the pulse shape, the signal folded at the candidate period. A pulsar shows a
   consistent peak; noise looks flat or random.
2. **Subints (time)** — signal vs. time through the observation. A real, persistent source shows
   a vertical track that stays put; RFI comes and goes or drifts.
3. **Subbands (frequency)** — signal vs. observing frequency. A pulsar is broadband (present
   across the band, with the expected dispersion sweep); narrowband blips are usually RFI.
4. **DM curve** — signal-to-noise vs. dispersion measure. A real astrophysical signal peaks at a
   non-zero DM; a peak at DM ≈ 0 is terrestrial interference.

**Single-pulse candidates** are individual bright pulses rather than a fold. Here the viewer
shows the S/N and DM histograms; a real single pulse again peaks at a non-zero DM.

Alongside the plots the viewer shows the candidate's measured parameters (period, DM, sky
position, telescope) and — as reference context — a galactic-DM estimate for that direction and
any nearby **known pulsars**, so you can recognize a re-detection of a catalogued source.

## Recording a grade

You classify the candidate. The main options:

- **Not a pulsar / Maybe / Is a pulsar** — for each sub-plot on a prepfold candidate, your read
  of that panel (novice graders use these; expert mode collapses them).
- **Noise** — no real signal.
- **RFI** — terrestrial interference (the tell-tale DM ≈ 0, narrowband, or intermittent).
- **Known pulsar** — a real signal, but a re-detection of a catalogued source; you enter the
  known source name.
- **New pulsar** — a real, convincing signal that isn't a known source. This is the exciting one
  — but grade honestly; consensus and expert follow-up are what confirm it.

You can also leave a **comment**. When your rating is complete the **Finish** button records your
grade and moves you to the next candidate.

## Keyboard grading

Grading is faster from the keyboard. The common bindings:

- **`a`** — previous candidate;
- **`d`** — skip / next candidate;
- the grading keys set the rating for the panel your focus is on and advance through the
  sub-plots automatically, so you can grade a whole candidate without reaching for the mouse.

Take the extra second on hard candidates — an accurate "maybe" is more useful than a fast wrong
"noise."

## Skipping and un-grading

- **Skip** — move past a candidate without grading it (you're unsure, or want to come back).
  Skipping advances to the next candidate and does not record a vote. (The Skip button briefly
  disables itself while it records, so a double-click can't accidentally skip two candidates.)
- **Ungrade** — retract a grade you already gave. Your vote is removed; if that candidate had
  reached consensus on the strength of your vote, it returns to the queue.

Your grade for a candidate is always tied to *that* candidate — grades are recorded when you
click Finish, one per candidate, and re-grading the same candidate updates your existing vote
rather than adding a second one. You can't accidentally grade the wrong plot by navigating
quickly.

## What happens to your grade

Each candidate is graded independently by several members; votes are weighted by grading
experience. When a candidate's combined weight crosses the survey's threshold it is **finished**
with a consensus verdict and leaves everyone's queue. You can watch a survey's totals — how many
finished, how many new-pulsar candidates — on its dashboard, and your own contribution under
[activity](03-certification-and-activity.md).
