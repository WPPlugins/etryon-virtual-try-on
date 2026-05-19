# gettext template (developer notes)

WordPress does not load this file. It is for developers maintaining the plugin repository.

**Shipped in releases:** English UI plus `etryon-virtual-try-on.pot` in this folder. No committed `.po` / `.mo`.

**Refresh the POT** when translatable strings change:

```bash
cd path/to/etryon-virtual-try-on
npm run i18n:pot
```

**Merchants** needing another language: create `etryon-virtual-try-on-{locale}.po` from the POT (Poedit, Loco Translate, etc.), compile to `.mo`, install where WordPress resolves plugin translations (commonly `wp-content/languages/plugins/`).

**Compile:** save in Poedit, or `msgfmt -o file.mo file.po`, or `wp i18n make-mo languages` (WP-CLI).

Full release steps: `../../RELEASE-etryon-virtual-try-on.md` (from this file’s directory).
