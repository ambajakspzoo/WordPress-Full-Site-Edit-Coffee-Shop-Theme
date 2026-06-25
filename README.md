# Brew & Bean

A warm, minimal Full Site Editing (FSE) WordPress theme for neighborhood coffee shops. Includes custom Gutenberg blocks built with React, block patterns, style variations, and custom post types for menus and testimonials.

## Requirements

- WordPress 6.4 or later
- PHP 8.0 or later
- Node.js 18+ and npm (for building custom blocks)

## Installation

1. Copy the theme folder into your WordPress `wp-content/themes/` directory.
2. Run `npm install` and `npm run build` to compile the custom blocks (see [Development](#development)).
3. Activate **Brew & Bean** under **Appearance → Themes**.
4. On first activation, the theme seeds demo menu items and testimonials.

## Development

Custom blocks live in `src/blocks/` and are compiled to `build/` with [@wordpress/scripts](https://www.npmjs.com/package/@wordpress/scripts).

```bash
# Install dependencies
npm install

# Production build
npm run build

# Watch mode during development
npm start
```

The build step compiles JavaScript and SCSS, then copies `block.json` files into each block's output directory. WordPress loads blocks from `build/` at runtime.

## Custom Blocks

| Block | Name | Description |
|-------|------|-------------|
| Hero | `brew-bean/hero` | Welcome banner with title, tagline, and CTA |
| Menu | `brew-bean/menu` | Interactive menu display with category filtering |
| Opening Hours | `brew-bean/opening-hours` | Weekly hours schedule |
| Gallery | `brew-bean/gallery` | Photo gallery for the shop |
| Testimonials | `brew-bean/testimonials` | Customer testimonial slider |

## Custom Post Types

- **Menu** (`bb_menu_item`) — Individual menu items with categories (coffee, tea, cakes, etc.)
- **Testimonials** (`bb_testimonial`) — Customer quotes for the testimonials block

Both post types are REST-enabled and used by the Menu and Testimonials blocks via the theme REST API.

## Style Variations

Switch between color schemes under **Appearance → Editor → Styles**:

- **Default** — Warm cream and espresso palette
- **Dark Roast** — Dark mode variant
- **Holiday** — Seasonal red and green accents

## Theme Structure

```
brew-bean/
├── build/              # Compiled block assets (gitignored; run npm run build)
├── inc/                # PHP includes (CPTs, REST API, seed data, etc.)
├── parts/              # Template parts (header, footer, sidebar, …)
├── patterns/           # Block patterns
├── src/blocks/         # Block source (React + SCSS)
├── styles/             # Style variation JSON files
├── templates/          # Block theme templates
├── functions.php
├── style.css
├── theme.json
└── webpack.config.js
```

## Block Patterns

Patterns are registered under the **Brew & Bean** category and include layouts for homepage, hero, menu, gallery, testimonials, blog, about, and contact pages.

## License

GNU General Public License v2 or later. See [style.css](style.css) for the full license header.
