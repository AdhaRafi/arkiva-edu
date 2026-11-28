# Design Direction (DESIGN.md)

## Visual Reference & Identity
- **Product Name & Logo:** `Arkiva Edu` using the official book + graduation-cap `A` + phoenix/fountain-pen + speech-bubble emblem (`/images/arkiva-logo-icon.png`, `/images/arkiva-logo-full.png`, and `/favicon.png`), paired with plum `#3E1959` (`Arkiva`) and coral-red `#C82E29` (`Edu`).
- **Reference:** Directly modeled after *Interactive Kids Learning Website Design* by Yscale Studio (`https://dribbble.com/shots/27631071-Interactive-Kids-Learning-Website-Design`), adapted for Indonesian **SD**, **SMP**, and **SMA** English learners with stage-switching tabs and real database content.
- **Dials:** `Dial: ENERGY 3 / RHYTHM 3 / MOTION 2`
- **Core Aesthetic:** Soft, airy, borderless editorial playfulness:
  - Alternating **warm cream (`#FAF5EC`)** and **crisp white (`#FFFFFF`)** bands (`#131218` and `#1A1822` in dark mode).
  - **Scalloped wavy SVG edges** transitioning the centered cream hero into a full-width stage showcase image, and transitioning the page into the warm-cream footer.
  - **12-point starburst photo masks** and playful geometric doodles (lime half-arch `#97C95C`, periwinkle starburst `#9CB6F0`, warm orange 3-petal splash `#FF6314`) framing the centered hero stack.
  - **Zero harsh black borders**; elevation and separation come from pastel fills (`#ECE4FF`, `#FAF0D7`, `#EEF9EB`, `#EAF3FA`), `16px-28px` rounded containers, and full-pill (`9999px`) primary/secondary buttons.

## Color System (WCAG AA Verified)
- **Primary Brand Violet:** `#5B32F0` (`#FFFFFF` text = `6.65:1`; on `#FAF5EC` = `6.12:1`).
- **Playful Warm Orange:** `#FF7A1A` fill with `#141418` dark ink (`7.04:1`) on high-emphasis banner CTAs; `#C2410C` (`4.77:1` on cream) for the two-tone wordmark accent; `#FDECE2` peach pill with `#9A3412` text (`6.36:1`).
- **Stage Pastel Highlights (each >= 8.4:1 text contrast):**
  - **SD:** Soft buttercream & mint (`#EEF9EB` / `#FAF0D7`, ink `#14532D` = `8.41:1`)
  - **SMP:** Soft sky & aqua (`#EAF3FA`, ink `#1E3A8A` = `9.22:1`)
  - **SMA:** Soft lavender (`#ECE4FF`, ink `#3B1D9E` = `9.22:1`)
- **Neutrals:** Heading ink `#141418` (`16.92:1` on cream), body ink `#52525B` (`7.12:1` on cream, `7.73:1` on white), secondary pill outline `#6D5CE7` (`4.46:1` on cream).

## Typography
- **Display Headings (`--font-display`):** `Fredoka` (`600`/`700`), soft rounded terminals matching the playful warmth of the reference headline (`line-height: 1.15`).
- **Body & UI (`--font-sans`):** `Plus Jakarta Sans` (`400`-`700`) for clean Indonesian/English legibility.

## Section Rhythm (RHYTHM 3)
1. Seamless warm-cream navbar + centered hero with stage switcher (`SD`/`SMP`/`SMA`), floating doodles, starburst student cutouts, dual pill CTAs, and **scalloped wave bottom edge** overlapping a wide stage scene.
2. Interactive stage lesson cards on crisp white (`#FAF7F0` rounded cards with inner rounded photos).
3. **3 Fanned Step Cards** (`-3deg` lavender `01.`, `0deg` charcoal `#141418` `02.`, `+3deg` warm sand `03.`) with bottom photos.
4. Contained **Royal-Violet Rounded Banner** displaying real live curriculum metrics from PostgreSQL (`Jenjang`, `Pelajaran`, `Soal Interaktif`).
5. Pastel rounded cards grid for active topics and exercise types (`Pilihan Ganda`, `Isian Singkat`, `Menjodohkan Kata`).
6. Large warm-cream rounded split card (left rounded classroom image + right 2x2 learning experience highlights).
7. **Interactive 4-Panel Expanding Photo Accordion** (`SD`, `SMP`, `SMA`, `Progres Siswa`) where clicking a panel expands it to wide view with dark bottom scrim and white caption.
8. Contained purple bottom CTA card with decorative cyan arch + orange pill CTA, followed by a **scalloped-top warm-cream footer**.
