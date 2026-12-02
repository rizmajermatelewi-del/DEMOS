// ponytail: runtime HU->EN swap of rendered text by dictionary, so the app code stays Hungarian-only.
// Same file is copied into each demo (separate Vercel projects); add a shared package if more demos need it.
const MONTHS = { 'jan.': 'Jan', 'febr.': 'Feb', 'márc.': 'Mar', 'ápr.': 'Apr', 'máj.': 'May', 'jún.': 'Jun', 'júl.': 'Jul', 'aug.': 'Aug', 'szept.': 'Sep', 'okt.': 'Oct', 'nov.': 'Nov', 'dec.': 'Dec',
  január: 'January', február: 'February', március: 'March', április: 'April', május: 'May', június: 'June', július: 'July', augusztus: 'August', szeptember: 'September', október: 'October', november: 'November', december: 'December' }
const DAYS = { hétfő: 'Monday', kedd: 'Tuesday', szerda: 'Wednesday', csütörtök: 'Thursday', péntek: 'Friday', szombat: 'Saturday', vasárnap: 'Sunday' }
const L = String.raw`[\p{L}]`
const MONTH_RE = new RegExp(String.raw`(${Object.keys(MONTHS).map((m) => m.replace('.', String.raw`\.`)).join('|')}) (\d{1,2})\.,?`, 'gu')
const word = (alts) => new RegExp(String.raw`(?<!${L})(${alts})(?!${L})`, 'gu')
const RULES = [
  [MONTH_RE, (_, m, d) => `${MONTHS[m]} ${d},`],
  [word(Object.keys(DAYS).join('|')), (d) => DAYS[d]],
  [/(\d{1,2}:\d{2}) és (\d{1,2}:\d{2}) között/g, '$1 to $2'],
  [/(\d+) perc/g, '$1 min'],
  [/még (\d+) hely/g, '$1 spots left'],
  [/Nyitva éjfélig/g, 'Open until midnight'],
  [/Nyitva (\S+)-ig/g, 'Open until $1'],
  [/\bma (\S+)-kor nyitunk/g, 'opens today at $1'],
  [/Utána még (\d+) szabad hely marad erre az estére\./g, 'That leaves $1 free seats for the evening.'],
  [/Erre az estére már csak (\d+) hely maradt\./g, 'Only $1 seats left for this evening.'],
  [/(\d+) alkalom/g, '$1 sessions'],
  [/holnap (\S+)-kor nyitunk/g, 'opens tomorrow at $1'],
  [word('holnap'), 'tomorrow'],
  [word('Zárva'), 'Closed'],
  [/kb\./g, 'approx.'],
  [/ \/ fő/g, ' / person'],
  [/(\d+) fő(?![\p{L}])/gu, (_, n) => `${n} ${n === '1' ? 'person' : 'people'}`],
]
const ATTRS = ['placeholder', 'aria-label', 'alt', 'title']

export function initI18n(dict) {
  const KEY = 'demo-lang'
  let lang = 'en'
  try { lang = localStorage.getItem(KEY) || (navigator.language.toLowerCase().startsWith('hu') ? 'hu' : 'en') } catch {}

  const exact = (s) => dict[s] ?? (/^[„"](.+)[”"]$/.test(s) && dict[s.slice(1, -1)] ? `“${dict[s.slice(1, -1)]}”` : null)
  const translate = (raw) => {
    const t = raw.trim()
    if (!t) return raw
    let out = exact(t)
    if (out == null) {
      // composite strings like "december 3., csütörtök, női hajvágás, 45 perc": translate each part
      out = t.split(' · ').map((seg) => exact(seg) ?? seg.split(', ').map((p) => exact(p) ?? p).join(', ')).join(' · ')
      for (const [re, to] of RULES) out = out.replace(re, to)
    }
    return out === t ? raw : raw.replace(t, out)
  }

  const orig = new WeakMap() // node -> Hungarian original
  const mine = new WeakMap() // node -> value we wrote, to ignore our own mutations
  const text = (n) => {
    if (mine.get(n) === n.nodeValue) return
    orig.set(n, n.nodeValue)
    const v = lang === 'en' ? translate(n.nodeValue) : n.nodeValue
    mine.set(n, v)
    if (v !== n.nodeValue) n.nodeValue = v
  }
  const attrOrig = new WeakMap()
  const attrs = (el) => {
    for (const a of ATTRS) {
      if (!el.hasAttribute?.(a)) continue
      const store = attrOrig.get(el) ?? {}
      const cur = el.getAttribute(a)
      if (store[a]?.out !== cur) store[a] = { hu: cur }
      const v = lang === 'en' ? translate(store[a].hu) : store[a].hu
      store[a].out = v
      attrOrig.set(el, store)
      if (v !== cur) el.setAttribute(a, v)
    }
  }
  const walk = (root) => {
    if (root.nodeType === 3) return text(root)
    if (root.nodeType !== 1 || root.closest?.('script,style,[data-no-i18n]')) return
    attrs(root)
    const w = document.createTreeWalker(root, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT)
    for (let n = w.nextNode(); n; n = w.nextNode()) {
      if (n.nodeType === 1) { if (n.closest('script,style,[data-no-i18n]')) continue; attrs(n) } else if (!n.parentElement?.closest('script,style,[data-no-i18n]')) text(n)
    }
  }
  const refresh = () => {
    document.documentElement.lang = lang
    for (const n of [document.head.querySelector('title'), document.body]) if (n) {
      const w = document.createTreeWalker(n, NodeFilter.SHOW_TEXT)
      for (let t = w.nextNode(); t; t = w.nextNode()) if (orig.has(t)) { mine.delete(t); t.nodeValue = orig.get(t) }
    }
    walk(document.head.querySelector('title') ?? document.body)
    walk(document.body)
    btn.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.l === lang)))
  }

  const btn = document.createElement('div')
  btn.dataset.noI18n = ''
  btn.setAttribute('role', 'group')
  btn.setAttribute('aria-label', 'Language')
  btn.style.cssText = 'position:fixed;left:16px;bottom:16px;z-index:2147483000;display:flex;border-radius:999px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.25);font:600 13px/1 system-ui,sans-serif'
  btn.innerHTML = ['hu', 'en'].map((l) => `<button data-l="${l}" style="all:unset;cursor:pointer;padding:9px 12px;background:#111;color:#fff">${l.toUpperCase()}</button>`).join('')
  btn.addEventListener('click', (e) => {
    const l = e.target.closest('button')?.dataset.l
    if (!l || l === lang) return
    lang = l
    try { localStorage.setItem(KEY, l) } catch {}
    refresh()
    btn.querySelectorAll('button').forEach((b) => { b.style.background = b.dataset.l === lang ? '#fff' : '#111'; b.style.color = b.dataset.l === lang ? '#111' : '#fff' })
  })
  document.body.append(btn)
  btn.querySelectorAll('button').forEach((b) => { b.style.background = b.dataset.l === lang ? '#fff' : '#111'; b.style.color = b.dataset.l === lang ? '#111' : '#fff' })

  new MutationObserver((ms) => {
    for (const m of ms) {
      if (m.type === 'characterData') text(m.target)
      else if (m.type === 'attributes') attrs(m.target)
      else m.addedNodes.forEach(walk)
    }
  }).observe(document.body, { subtree: true, childList: true, characterData: true, attributes: true, attributeFilter: ATTRS })
  refresh()
  return { translate }
}
