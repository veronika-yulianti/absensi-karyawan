---
version: alpha
name: Booking.com
description: "A deep-blue (#003580) trust-forward travel interface where a brighter action blue (#0071C2) drives the booking flow and warm yellow (#FFB700) highlights deals and ratings, all built for a dense, decisive search-to-reserve journey across millions of properties."

colors:
  primary: "#003580"
  on-primary: "#FFFFFF"
  primary-hover: "#00224F"
  action: "#0071C2"
  action-hover: "#005999"
  highlight: "#FFB700"
  highlight-ink: "#1A1A1A"
  ink: "#1A1A1A"
  ink-muted: "#595959"
  ink-subdued: "#6B6B6B"
  canvas: "#FFFFFF"
  surface-1: "#F5F5F5"
  surface-2: "#EBF3FF"
  border: "#E0E0E0"
  review-score: "#003580"
  success: "#008009"
  error: "#CC0000"

typography:
  display:
    fontFamily: "BlinkMacSystemFont, -apple-system, Roboto, Helvetica Neue, Arial, sans-serif"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 1.15
    letterSpacing: -0.01em
  body:
    fontFamily: "BlinkMacSystemFont, -apple-system, Roboto, Helvetica Neue, Arial, sans-serif"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 1.43
    letterSpacing: 0em

spacing:
  base: 8px
  scale: [4, 8, 12, 16, 24, 32, 40, 48, 64, 96]

radius:
  sm: 4px
  md: 8px
  lg: 12px
  pill: 9999px

shadows:
  card: "0 1px 6px rgba(0,0,0,0.10)"
  elevated: "0 4px 16px rgba(0,0,0,0.16)"
  popover: "0 2px 12px rgba(0,0,0,0.20)"

motion:
  duration-fast: 100ms
  duration-base: 200ms
  easing: cubic-bezier(0.4, 0, 0.2, 1)
---

## Rationale

**Blue is trust at the scale of millions of bookings** — Booking.com's deep blue (#003580) is the bedrock of a brand whose entire job is to make strangers comfortable paying for a room they have never seen in a city they may have never visited. Blue reads as institutional, dependable, and calm — the opposite of the anxiety that comes with travel spending. The deep brand blue owns the header, the logo, and the review-score badge, while a brighter, more legible action blue (#0071C2) carries the buttons. Two blues, two jobs: one establishes trust, the other invites the click.

**Yellow is urgency without alarm** — Travel inventory is perishable and scarce — "Only 2 rooms left at this price." Booking.com uses warm yellow (#FFB700) for exactly these moments: deal flags, genius/loyalty highlights, and the star ratings that signal quality. Yellow against the cool blue palette creates a deliberate temperature contrast that makes promotions and scarcity cues jump off an otherwise calm page. It is the visual equivalent of a friendly nudge to decide now.

**Density serves the decisive traveler** — A search for a city can return thousands of properties, each with a price, a review score, a photo, amenities, cancellation terms, and scarcity flags. The design system packs this into compact, scannable result rows with a 14px body and tight 8px rhythm because travelers compare options fast and decide on price-plus-score. This is not a minimalist lifestyle app — it is a high-information marketplace optimized for comparison and conversion.

**Every screen points at the booking flow** — From the first search box to the final reserve button, the design relentlessly funnels toward reservation. Action blue buttons, persistent price-and-availability summaries, and clear cancellation messaging reduce hesitation at each step. The review score badge — white number on deep blue — appears everywhere as a portable trust token that travels with the property from search result to checkout.

## 1. Visual Theme & Atmosphere
Booking.com feels like a trusted, slightly utilitarian travel agent who happens to know every hotel on earth. The deep blue header anchors every page; below it sits a bright white workspace dense with comparable options. The atmosphere is confident and transactional rather than aspirational — the photography of properties does the dreaming, while the UI handles the deciding. Warm yellow accents punctuate the cool field to surface deals and scores.

The search results page is the heart of the product: a left-rail filter column (price, review score, property type, amenities, neighborhood) beside a vertical list of property cards. Each card pairs a photo carousel with a dense information block and a prominent price. Property detail pages expand into room-type comparison tables, and the booking flow collapses everything into a focused single-column form with a persistent price summary.

## 2. Color System
**Brand and trust blues**:
- Primary deep blue: #003580 — header, logo, review-score badge, key headings
- Primary hover: #00224F — darker press state for deep-blue surfaces
- Action blue: #0071C2 — primary buttons, links, interactive controls
- Action hover: #005999 — button press confirmation

**Highlight**:
- Yellow: #FFB700 — deal flags, scarcity cues, star ratings, Genius loyalty badges
- Highlight ink: #1A1A1A — dark text placed on yellow for legibility

**Surfaces**:
- Canvas: #FFFFFF — page and card background
- Surface 1: #F5F5F5 — section backgrounds, alternating rows, input fills
- Surface 2: #EBF3FF — soft blue-tinted info panels and selected states
- Border: #E0E0E0 — card edges and dividers

**Text**:
- Primary ink: #1A1A1A — property names, prices, headings
- Muted: #595959 — descriptions, secondary metadata
- Subdued: #6B6B6B — fine print, disabled labels

**Semantic**:
- Success: #008009 — "Free cancellation," confirmation states
- Error: #CC0000 — sold-out, validation errors, price-increase warnings

The review-score badge always renders as a white number on #003580 — a fixed, recognizable trust token that must not be recolored.

## 3. Typography
Booking.com leans on a system font stack (BlinkMacSystemFont / -apple-system / Roboto) rather than a custom display face — a deliberate choice for a global, performance-critical marketplace where pages must render instantly across hundreds of millions of devices and dozens of scripts. The native UI font also makes the product feel like part of the user's operating system: familiar and trustworthy.

At display scale (page titles, property names, prices): 24–36px, weight 700, slight −0.01em tracking. Prices are given strong weight because price is the primary comparison axis in travel search.

At body scale (descriptions, amenities, metadata): 12–14px, weight 400–600. Amenity labels and key facts run at 600 for scannability; supporting prose runs at 400. The dense result rows depend on this weight contrast to stay readable at small sizes.

The review-score badge uses bold tabular numerals so scores like "8.9" align cleanly across a long results list, making quality easy to compare at a glance.

## 4. Components & Patterns
**Property result card**:
- Left: photo with carousel dots and a heart "save" control
- Right: property name (action blue, clickable), location link, key amenities, review-score badge + word rating ("Wonderful")
- Far right: price block with strikethrough original, final price, taxes note, and action-blue "See availability" button
- Yellow deal flag and "Only X left" scarcity cue when applicable

**Review-score badge**:
- Deep-blue rounded square with a white score number (e.g., "9.2")
- Accompanied by a word rating and review count — a portable trust token reused across every surface

**Search bar**:
- Horizontal pill split into Destination, Check-in/Check-out date range, and Guests/Rooms
- Yellow or action-blue "Search" button at the right end
- Sticky to the top of results so a new search is always one step away

**Filter rail**:
- Left column of collapsible filter groups: price slider, review score, star rating, property type, amenities, neighborhood
- Live result count updates as filters toggle
- Selected filters render as removable chips above the results

**Room-type table** (property detail):
- Rows of room options with occupancy, bed config, cancellation policy, price
- Free-cancellation rows flagged in green; non-refundable clearly labeled
- Action-blue "Reserve" button per row with a quantity stepper

**Price summary panel**:
- Sticky sidebar in the booking flow showing dates, nights, room, taxes, and total
- Free-cancellation reassurance and "No prepayment needed" messaging in green

**Scarcity and deal flags**:
- Yellow pills for "Genius discount," "Deal," and "Mobile-only price"
- Red text for "Sold out for your dates" and "In high demand"

**Map view toggle**:
- Split or full-screen map with price-pin markers
- Clicking a pin opens a mini property card; pins update with filters

## 5. Spacing & Layout
Booking.com uses an 8px base grid. Result cards carry 16px internal padding with a 12px gap between cards. The filter rail is roughly 280px wide on desktop; the results column fills the remaining width up to a centered max of ~1140px.

Result rows are intentionally dense — a typical property card runs 180–220px tall to fit a photo, full information block, and price column side by side. On mobile the card restacks vertically and the filter rail collapses behind a sticky "Filter / Sort" bar.

The booking flow uses a two-column layout on desktop (form left, sticky price summary right) collapsing to a single column with the price summary pinned to the bottom on mobile. Edge gutters are 16px on mobile and 24px on desktop.

## 6. Motion & Interaction
**Filter application**: toggling a filter updates the result count and list in place at 200ms `cubic-bezier(0.4, 0, 0.2, 1)` — fast feedback that keeps the comparison loop tight.

**Photo carousel**: property card images advance with a 200ms slide; carousel dots update to show position without leaving the card.

**Map pin interaction**: clicking a price pin pops a mini-card at 150ms; the corresponding list item briefly highlights to link map and list views.

**Scarcity emphasis**: "Only X left" and price-drop flags appear with a brief 100ms color settle rather than continuous animation — urgency without distraction.

**Skeleton loading**: gray placeholder result rows fill the list while a search resolves, sized to real card dimensions to prevent layout shift during a slow network.

## Accessibility

### Contrast Ratios
- **#1A1A1A ink on #FFFFFF canvas**: 17.9:1 — passes AAA
- **#595959 muted on #FFFFFF**: 7.0:1 — passes AAA
- **#6B6B6B subdued on #FFFFFF**: 5.3:1 — passes AA
- **#FFFFFF on #003580 deep blue**: 11.7:1 — passes AAA (review badge, header)
- **#FFFFFF on #0071C2 action**: 4.6:1 — passes AA (button labels)
- **#1A1A1A on #FFB700 highlight**: 11.4:1 — passes AAA (dark text on yellow)
- **#008009 success on #FFFFFF**: 4.7:1 — passes AA
- **#CC0000 error on #FFFFFF**: 5.9:1 — passes AA

### Minimum Requirements
- **Touch target**: 44×44px minimum for filter toggles, date cells, and reserve buttons
- **Focus indicator**: 2px solid #0071C2 outline with 2px offset on all interactive controls
- **Color independence**: scarcity and cancellation status must always pair color with a text label ("Free cancellation," "Sold out") — never color alone

### Motion
- Respects `prefers-reduced-motion`: yes — carousel slides, map pin pops, and filter transitions are suppressed
- Under reduced motion, filtered results update instantly and carousel images cross-fade or jump rather than slide

### Notes
- Yellow (#FFB700) must always carry dark (#1A1A1A) text — white text on yellow fails AA badly; the dark-on-yellow pairing is the only approved combination
- The review-score badge is a fixed brand token: white on #003580 at 11.7:1 — it must never be recolored to action blue or placed on a light background
- Date-picker cells and price values must use tabular numerals and explicit labels so screen readers announce full dates and totals, not ambiguous fragments
- Scarcity messaging ("Only 2 left") is a persuasion pattern that must remain factually accurate and accessible as text, not conveyed by color or animation alone
