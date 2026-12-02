# Changelog

## 1.0.1 (2026-12-02)

Moodle 5.3 build.

- Follows Moodle 5.3 light, dark and auto colour modes: all theme colours are now CSS variables with a tuned dark palette.
- Header rebuilt for the 5.3 React navigation and the colour mode switch.
- Login form uses the 5.3 core form, with icons inside the fields.
- Site home "Available courses" list shown as a card grid.
- Fixed template comments that printed stray text on the login page and in the footer.
- Passes the Moodle code checker, PHPDoc checker, Mustache lint, stylelint and PHPUnit with no warnings.
- Footer and dashboard links skip pages the site has switched off (dashboard, My courses).
- Course card progress bars are announced properly by screen readers.

## 1.0.0 (2026-12-02)

First release for Moodle 4.5 LTS.

- Landing page with hero, numbers, featured courses, categories, features, testimonials, partner logos and call to action.
- Course hero with progress ring and resume button; numbered module cards; modern activity rows.
- Course catalogue card grid; dashboard welcome banner; activity progress strip.
- Split-screen and centred login layouts.
- Six colour presets, custom colours, three bundled fonts and three corner styles.
- Privacy provider, PHPUnit and Behat tests.
