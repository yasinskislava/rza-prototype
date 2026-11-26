# Riget Zoo Adventures – Boilerplate Prototype

Example multipage front end for the T Level DPDD Task 1 scenario (RZA), built with HTML, CSS and Bootstrap 5.3.
It is a **static prototype**: forms validate in the browser but nothing is saved, and all bookings, prices and points are dummy data.

## How to run
Open `index.html` in a browser. An internet connection is needed because Bootstrap loads from the jsDelivr CDN.

## File structure
```
rza-prototype/
├── index.html          Home – intro + links to the three services
├── tickets.html        Zoo ticket booking (date, ticket types, order summary)
├── hotel.html          Hotel availability search + room cards
├── education.html      Teaching resources by key stage (tabs) + school visit form
├── register.html       Account registration (GDPR opt-in consent)
├── login.html          Log in (+ prototype shortcut to account page)
├── account.html        Logged-in dashboard: bookings, loyalty points, rewards, settings
├── accessibility.html  Accessibility statement + report-a-problem form
├── css/style.css       Brand colours, small tweaks, high-contrast / large-text modes
└── js/main.js          Accessibility toolbar + Bootstrap form validation
```

## How the brief maps to pages
| Client requirement | Where |
|---|---|
| Book zoo tickets | `tickets.html` |
| Check availability / book hotel | `hotel.html` |
| Materials for educational visits | `education.html` |
| Account registration / manage bookings | `register.html`, `login.html`, `account.html` |
| Accessibility features | toolbar on every page, skip link, labels/ARIA, `accessibility.html` |
| Loyalty and reward scheme | `account.html` (points, progress, rewards), points shown on `tickets.html` |

## Next steps for learners
- Add JavaScript to calculate ticket totals and loyalty points live.
- Check both passwords match on `register.html`.
- Replace grey `.img-placeholder` boxes with real images and meaningful `alt` text.
- Connect forms to a back end and database (hash passwords, validate server-side).
