# DIPEO Modern University

A free, fully redesigned Moodle theme for universities, colleges, schools and academies.
It replaces the classic Moodle look with a modern campus experience, while staying a
child of Boost, so every standard Moodle feature keeps working.

## Features

- **Landing page** with eight sections you can switch on or off: hero with course search,
  headline numbers, featured courses, faculty and category tiles, feature cards,
  testimonials, partner logos and a call to action.
- **Modern course template**: a course hero with the cover image, lecturers, module and
  activity counts, a progress ring and a "Resume course" button that opens the next
  unfinished activity. Modules appear as numbered cards with clean activity rows.
- **Course catalogue** as a responsive card grid with images, categories, lecturers,
  activity counts and the learner's progress.
- **Dashboard welcome banner** with a time-of-day greeting, course numbers and
  "Continue learning" cards.
- **Activity strip** above every activity: back to the course and course progress.
- **Login page**: split screen or a centred card over an image, with visible labels and a
  show-password control.
- **Header** with logo or monogram, pill navigation, course search and an optional
  call-to-action button.
- **Footer** with about text, two link columns, contact details and social links.
- **Six colour presets** (Indigo, Emerald, Crimson, Ocean, Royal, Sunset) plus custom colours,
  three corner styles and three bundled fonts (Manrope, Inter, Plus Jakarta Sans).
- **Privacy-friendly**: fonts are bundled and load from your site; no third-party services.
- Accessible focus states, reduced-motion support and responsive layouts down to phone width.

## Requirements

- Moodle 5.3 (2026100500 or later). For Moodle 4.5 LTS, use the `MOODLE_405_STABLE` branch.
- Theme Boost (part of Moodle core).

## Installation

1. Download the ZIP and go to *Site administration > Plugins > Install plugins*, or unzip it
   into `public/theme/dipeouni` (Moodle 5.1 and later keep web files in `public/`).
2. Complete the upgrade.
3. Choose the theme at *Site administration > Appearance > Themes*.
4. Configure it at *Site administration > Appearance > Themes > DIPEO Modern University*.

## Settings

| Tab | What you can change |
| --- | --- |
| Brand | Colour preset, custom colours, font, corner style, logo, favicon, tagline, header button |
| Home page | Hero image, texts, search, buttons; every landing-page section and its content |
| Courses and dashboard | Default course image, dashboard welcome banner |
| Login page | Layout, image, heading, text and points |
| Footer | About text, two link columns, contact details, social links, copyright |
| Advanced | Raw initial SCSS and raw SCSS |

List settings use one item per line with fields separated by `|`, for example
`Title|Text|icon` for feature cards.

## Support and source

- Source code and issues: https://github.com/DIPEO-LearnTech/moodle-theme_dipeouni
- Custom development: https://dipeo.co.za/contact/

## Licence

Code: GNU GPL v3 or later. Bundled fonts: SIL Open Font License 1.1 (see `fonts/README.md`).
Default images were created for this theme and are released under the GPL with it.

Copyright 2026 DIPEO LearnTech (Pty) Ltd.
