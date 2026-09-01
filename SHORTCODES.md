## Shortcodes

Reusable content blocks for post and page content. Each returns escaped markup.

### `[callout]`
Coloured tip / info / warning box.

| Attr | Values | Default |
|------|--------|---------|
| `type` | `tip`, `info`, `warning` | `tip` |
| `title` | any text | per-type default |

```text
[callout type="warning" title="Back up first"]Run a backup before applying this migration.[/callout]
```

### `[download]`
A download button, or a file card.

| Attr | Values | Default |
|------|--------|---------|
| `type` | `button`, `card` | `button` |
| `variant` | `solid`, `outline`, `accent` (button only) | `solid` |
| `url` | file URL | `#` |
| `label` | button/card title | `Download` |
| `meta` | meta line (card only) | empty |

```text
[download variant="accent" url="/files/plugin.zip" label="Free download"]
[download type="card" url="/files/plugin.zip" label="product-name.zip" meta="v1.0.0 · 2.4 MB · ZIP"]
```

### `[product]`
Inline product summary card.

| Attr | Meaning | Default |
|------|---------|---------|
| `image` | image URL | empty |
| `title` | product name | `Product name` |
| `category` | badge text | empty |
| `price` | for example `$49` | empty |
| `rating` | 0 to 5 stars | `5` |
| `reviews` | for example `128 reviews` | empty |
| `url` | buy link | `#` |

### `[features]` and `[feature]`
Two-up feature grid. Wrap `[feature]` items in `[features]`.

| `[feature]` attr | Meaning | Default |
|------|---------|---------|
| `icon` | icon key: `bolt`, `lock`, `check`, `folder`, `download`, `box`, and more | `bolt` |
| `title` | feature title | empty |

```text
[features]
  [feature icon="bolt" title="Fast by default"]No render-blocking scripts.[/feature]
  [feature icon="lock" title="Private by design"]No third-party calls.[/feature]
[/features]
```

### `[proscons]`
Pros and cons columns. Pipe-separate the items.

```text
[proscons pros="Lightweight|Documented code|No third-party calls" cons="No page builder|Assumes some dev comfort"]
```

### `[stats]`
Three-figure stat row. `value:label` pairs, comma separated.

```text
[stats items="2.4kb:gzipped, 0:dependencies, 100:Lighthouse"]
```

### `[review]`
A single review card.

| Attr | Meaning | Default |
|------|---------|---------|
| `name` | reviewer name | empty |
| `rating` | 0 to 5 stars | `5` |
| `avatar` | image URL (else initials) | empty |

```text
[review name="Dana Kessler" rating="5"]Exactly what a review block should look like.[/review]
```

### Galleries and video
- The core `[gallery]` renders as the theme's 4-per-row (2 on mobile) grid.
- The core `[video]` shortcode is restyled to a rounded, bordered, fluid player. YouTube URLs on their own line embed responsively.
