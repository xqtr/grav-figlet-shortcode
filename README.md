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
    ├── vendor/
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
bin/grav clearcache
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

### List of Fonts

Use only the filename, without the extension, when using a font.

```text
1row.flf
3-d.flf
3d-ascii.flf
3d_diagonal.flf
3x5.flf
4max.flf
5lineoblique.flf
5x7.flf
6x9.flf
6x10.flf
acrobatic.flf
alligator.flf
alligator2.flf
alligator3.flf
alpha.flf
alphabet.flf
amc3line.flf
amc3liv1.flf
amcaaa01.flf
amcneko.flf
amcrazo2.flf
amcrazor.flf
amcslash.flf
amcslder.flf
amcthin.flf
amctubes.flf
amcun1.flf
ansi_regular.flf
ansi_shadow.flf
arrows.flf
ascii_new_roman.flf
avatar.flf
b1ff.flf
banner.flf
banner3-d.flf
banner3.flf
banner4.flf
barbwire.flf
basic.flf
bear.flf
bell.flf
benjamin.flf
bfraktur.tlf
big.flf
big_money-ne.flf
big_money-nw.flf
big_money-se.flf
big_money-sw.flf
bigchief.flf
bigfig.flf
binary.flf
block.flf
blocks.flf
bloody.flf
bolger.flf
braced.flf
bright.flf
broadway.flf
broadway_kb.flf
bubble.flf
bulbhead.flf
calgphy2.flf
caligraphy.flf
calvin_s.flf
cards.flf
catwalk.flf
chiseled.flf
chunky.flf
circle.tlf
coinstak.flf
cola.flf
colossal.flf
computer.flf
contessa.flf
contrast.flf
cosmic.flf
cosmike.flf
crawford.flf
crawford2.flf
crazy.flf
cricket.flf
cursive.flf
cyberlarge.flf
cybermedium.flf
cybersmall.flf
cygnet.flf
danc4.flf
dancingfont.flf
decimal.flf
defleppard.flf
delta_corps_priest_1.flf
diamond.flf
dietcola.flf
digital.flf
doh.flf
doom.flf
dotmatrix.flf
double.flf
doubleshorts.flf
drpepper.flf
dwhistled.flf
eftichess.flf
eftifont.flf
eftipiti.flf
eftirobot.flf
eftitalic.flf
eftiwall.flf
eftiwater.flf
electronic.flf
elite.flf
emboss.tlf
emboss2.tlf
emoji-truecolor.tlf
emoji.tlf
epic.flf
fauxcyrillic.tlf
fender.flf
filter.flf
fire_font-k.flf
fire_font-s.flf
flipped.flf
flowerpower.flf
fourtops.flf
fraktur.flf
frango.flc
fullcyrillic.tlf
funface.flf
funfaces.flf
future.tlf
fuzzy.flf
gb16fs.flf
ghost.flf
ghoulish.flf
glenyn.flf
goofy.flf
gothic.flf
graceful.flf
gradient.flf
graffiti.flf
greek.flf
halfiwi.flf
heart_left.flf
heart_right.flf
henry3d.flf
hex.flf
hieroglyphs.flf
hollywood.flf
horizontalleft.flf
horizontalright.flf
hz.flc
icl-1900.flf
impossible.flf
invita.flf
isometric1.flf
isometric2.flf
isometric3.flf
isometric4.flf
italic.flf
ivrit.flf
jacky.flf
jazmine.flf
jerusalem.flf
jis0201.flc
js_block_letters.flf
js_bracket_letters.flf
js_capital_curves.flf
js_cursive.flf
js_stick_letters.flf
katakana.flf
kban.flf
keyboard.flf
knob.flf
koholint.flf
kompaktblk.flf
konto.flf
kontoslant.flf
larry3d.flf
lcd.flf
lean.flf
letter.tlf
letters.flf
LICENSE
lildevil.flf
lineblocks.flf
linux.flf
lockergnome.flf
lower.flc
madrid.flf
makisupa.flf
marquee.flf
maxfour.flf
maxiwi.flf
merlin1.flf
merlin2.flf
mike.flf
mini.flf
miniwi.flf
mirror.flf
mnemonic.flf
modular.flf
mono9.flf
morse.flf
moscow.flf
mshebrew210.flf
muzzle.flf
nancyj-fancy.flf
nancyj-underlined.flf
nancyj.flf
nipples.flf
nscript.flf
ntgreek.flf
null.flc
nvscript.flf
o8.flf
octal.flf
ogre.flf
oldbanner.flf
os2.flf
pagga.tlf
patorjk-hex.flf
patorjks_cheese.flf
pawp.flf
peaks.flf
peaksslant.flf
pebbles.flf
pepper.flf
poison.flf
puffy.flf
puzzle.flf
pyramid.flf
rammstein.flf
rectangles.flf
red_phoenix.flf
relief.flf
relief2.flf
reverse.flf
roman.flf
rot13.flc
rot13.flf
rotated.flf
rounded.flf
rowancap.flf
rozzo.flf
runic.flf
runyc.flf
s-relief.flf
santaclara.flf
sblood.flf
script.flf
serifcap.flf
shadow.flf
shimrod.flf
short.flf
six-fo.flf
slant.flf
slide.flf
slscript.flf
small.flf
small_shadow.flf
small_slant.flf
smallcaps.flf
smblock.tlf
smbraille.tlf
smisome1.flf
smkeyboard.flf
smpoison.flf
smscript.flf
smshadow.flf
smslant.flf
smtengwar.flf
soft.flf
speed.flf
spliff.flf
stacey.flf
stampate.flf
stampatello.flf
standard.flf
starstrips.flf
starwars.flf
stellar.flf
stencil.flf
stforek.flf
stick_letters.flf
stop.flf
straight.flf
stronger_than_all.flf
sub-zero.flf
swampland.flf
swan.flf
sweet.flf
tanja.flf
tengwar.flf
term.flf
terminus.flf
terminus_dots.flf
test1.flf
the_edge.flf
thick.flf
thin.flf
THIRD_PARTY.md
this.flf
thorned.flf
threepoint.flf
ticks.flf
ticksslant.flf
tiles.flf
tinker-toy.flf
tombstone.flf
train.flf
trek.flf
tsalagi.flf
tubes-regular.flf
tubes-smushed.flf
tubular.flf
twisted.flf
twopoint.flf
ublk.flf
univers.flf
upper.flc
usaflag.flf
utf8.flc
varsity.flf
wavy.flf
weird.flf
wetletter.flf
whimsy.flf
wideterm.tlf
wow.flf
```