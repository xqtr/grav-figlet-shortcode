# grav-figlet-shortcode
Render ASCII art text from page content using FIGlet fonts through a simple shortcode.

### Features

- [figlet] shortcode for embedding ASCII art in any page
- Supports bundled FIGlet fonts (standard, slant, small, big, etc.)
- Supports custom .flf fonts placed inside the plugin's fonts/ directory
- Optional color parameter to control text color directly
- Works with Grav 2.0 and the Shortcode Core plugin

### Requirements

- Grav 2.0+
- Shortcode Core plugin (installed and enabled)
- PHP 8.1+ (required by bolk/text-figlet)

### Installation

#### Manual Installation

Create the plugin directory:
```bash
mkdir -p user/plugins/figlet-shortcode
```

Copy the plugin files into user/plugins/figlet-shortcode/. The structure should be:
```
    user/plugins/figlet-shortcode/
    ├── blueprints.yaml
    ├── figlet-shortcode.php
    ├── figlet-shortcode.yaml
    ├── composer.json
    ├── README.md
    ├── shortcodes/
    │   └── FigletShortcode.php
    ├── fonts/
    │   └── (custom .flf files, optional)
    └── templates/
        └── (empty directory, required)
```

Install the PHP dependencies:

```bash
cd user/plugins/figlet-shortcode
composer install
```
If you add or change autoloading later, run:
```bash
composer dump-autoload
```

Clear the Grav cache:

```bash
bin/grav clear
```

Log into the Grav Admin, go to Plugins, and enable Figlet Shortcode.

Note: The templates/ directory must exist (even if empty). Missing it can cause Admin 2.0 page editing to break.

#### Via GPM (if published to the Grav repository)

```bash
bin/gpm install figlet-shortcode
```

### Usage
#### Basic
```markdown
[figlet]Hello Grav[/figlet]
```

Choose a font
```markdown
[figlet font="slant"]Hello Grav[/figlet]
```

Set a color

```markdown
[figlet font="slant" color="#ffff00"]Hello Grav[/figlet]
```

### Parameters

|Parameter |Default |Description|
|--------- |--------|-----------|
|font	|standard	|Font name. Looks for <font>.flf in the plugin's fonts/ directory first, then falls back to the library's bundled fonts.|
|color	|(inherit)	|Any valid CSS color value (e.g. #ffff00, red, rgb(255,0,0)).|

### Custom Fonts

Download any .flf font from figlet.org or the FIGlet font archive.

Place the .flf file inside:
```text
    user/plugins/figlet-shortcode/fonts/
```    

Use the font name (without the .flf extension) in the shortcode:
```markdown
    [figlet font="mycustom"]Hello[/figlet]
```

The plugin resolves fonts in this order:

1. user/plugins/figlet-shortcode/fonts/<font>.flf
2. Bundled fonts from the bolk/text-figlet library

### Output

The shortcode renders the ASCII art inside a <pre> element:

```
<pre class="figlet-output">...</pre>
```

You can style it in your theme:

```
.figlet-output {
    color: inherit;
    line-height: 1.1;
    overflow-x: auto;
}
```
