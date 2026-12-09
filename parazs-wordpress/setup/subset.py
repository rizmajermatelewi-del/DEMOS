"""Build Hungarian-only WOFF2 subsets of the Parázs fonts for the child theme.

Run: python subset.py <theme fonts dir>
One file per style covers Basic Latin, Latin-1, Őő Űű and the punctuation the site uses,
instead of Google's separate latin + latin-ext files.
"""
import sys
from pathlib import Path
from fontTools.ttLib import TTFont
from fontTools.varLib import instancer
from fontTools import subset

SRC = Path(__file__).parent
OUT = Path(sys.argv[1])
OUT.mkdir(parents=True, exist_ok=True)

UNICODES = (
    list(range(0x20, 0x7F)) + list(range(0xA0, 0x100))
    + [0x150, 0x151, 0x170, 0x171]                        # Őő Űű
    + [0x2013, 0x2014, 0x2018, 0x2019, 0x201A, 0x201C, 0x201D, 0x201E, 0x2026, 0x2022, 0x2192, 0x2009, 0x202F, 0x25CF, 0x25CB]
)

FONTS = {
    # out name: (source, axis limits)
    'fraunces': ('Fraunces.ttf', {'wght': (400, 600), 'opsz': 96, 'SOFT': 0, 'WONK': 1}),  # headings only: fixed display optical size
    'fraunces-italic': ('Fraunces-Italic.ttf', {'wght': (400, 600), 'opsz': 96, 'SOFT': 0, 'WONK': 1}),
    'instrument-sans': ('InstrumentSans.ttf', {'wght': (400, 600), 'wdth': 100}),
    'jetbrains-mono': ('JetBrainsMono.ttf', {'wght': 500}),  # static: labels only use 500
}

for name, (src, limits) in FONTS.items():
    font = instancer.instantiateVariableFont(TTFont(SRC / src, lazy=False), limits)
    opts = subset.Options()
    opts.flavor = 'woff2'
    opts.layout_features = ['kern', 'liga', 'calt', 'ccmp', 'locl', 'mark', 'mkmk']
    opts.name_IDs = ['*']
    sub = subset.Subsetter(opts)
    sub.populate(unicodes=UNICODES)
    sub.subset(font)
    out = OUT / f'{name}.woff2'
    font.flavor = 'woff2'
    font.save(out)
    print(f'{out.name}: {out.stat().st_size // 1024} KB')
