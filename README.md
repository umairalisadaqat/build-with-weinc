# Build with WeInc

A WordPress plugin that adds a "Build my website" button linking to [WeInc](https://we.inc), the AI website builder. Visitors click the button, land on [my.we.inc](https://my.we.inc), describe the site they want, and WeInc builds it.

## Features

- Shortcode: `[weinc_build_button text="Build my website" prompt="A cafe site"]`
- Gutenberg block: "WeInc Build Button" (dynamic block, no build step, plain JS)
- Settings page (Settings > WeInc) with one option: a default prompt that prefills the builder
- No external requests, no tracking, no data collection
- Uninstall removes the single stored option

## Structure

```
build-with-weinc/
  build-with-weinc.php      Bootstrap: constants, includes, text domain
  includes/button.php       Shared renderer + URL builder (single escape point)
  includes/shortcode.php    [weinc_build_button] shortcode
  includes/block.php        Block registration + server render callback
  includes/settings.php     Settings API page (nonce via settings_fields)
  blocks/build-button/      block.json + plain-JS editor script
  assets/css/button.css     Button style (.bwweinc-button)
  uninstall.php             Deletes bwweinc_default_prompt
  readme.txt                WordPress.org readme
```

## License

GPL v2 or later. See [LICENSE](LICENSE).
