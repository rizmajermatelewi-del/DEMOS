import '@fontsource/gabarito/500.css'
import '@fontsource/gabarito/700.css'
import '@fontsource/gabarito/800.css'
import '@fontsource/albert-sans/400.css'
import '@fontsource/albert-sans/600.css'
import './style.css'
import { answer, missedCallSms, isOpen, nextOpening, dayLabel, SIZES, EXTRAS, HOURS, ft } from './assistant.js'

const $ = (s, el = document) => el.querySelector(s)
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches
const wait = (ms) => new Promise((r) => setTimeout(r, calm ? 0 : ms))

/* Open / closed pill in the header */
function paintStatus() {
  const now = new Date()
  const open = isOpen(now)
  $('[data-status]').classList.toggle('open', open)
  if (open) $('[data-status-text]').textContent = `Most nyitva, ${HOURS[now.getDay()][1]}:00-ig`
  else {
    const n = nextOpening(now)
    $('[data-status-text]').textContent = `Zárva · nyitunk ${dayLabel(n.day, now)} ${n.hour}:00`
  }
}
paintStatus()
setInterval(paintStatus, 60_000)

/* Chat */
const log = $('[data-log]')
const chipsEl = $('[data-chips]')
const form = $('[data-say]')
const input = form.q
let booking = null // { date, time, label, step: 'size' | 'name', size }

function bubble(who, text) {
  const li = document.createElement('li')
  li.className = `msg ${who}`
  li.textContent = text
  log.append(li)
  log.scrollTop = log.scrollHeight
  return li
}

async function botSay(text, chips = []) {
  chipsEl.replaceChildren()
  const typing = bubble('bot typing', '')
  typing.setAttribute('aria-label', 'Az asszisztens ír')
  typing.innerHTML = '<i></i><i></i><i></i>'
  await wait(650)
  typing.remove()
  bubble('bot', text)
  for (const c of chips) {
    const b = document.createElement('button')
    b.type = 'button'
    b.className = 'chip'
    b.textContent = c.label
    b.addEventListener('click', () => onChip(c))
    chipsEl.append(b)
  }
}

function ask(text) {
  bubble('me', text)
  const a = answer(text, new Date())
  return botSay(a.text, a.chips)
}

function onChip(c) {
  if (c.ask) return ask(c.ask)
  if (c.book) {
    bubble('me', c.label)
    booking = { ...c.book, label: c.label, step: 'size' }
    return botSay(`Rendben, ${c.label}. Mekkora a kutya?`, SIZES.map((s) => ({ label: s.label, size: s.id })))
  }
  if (c.size && booking) {
    bubble('me', c.label)
    booking.size = c.size
    booking.step = 'name'
    input.placeholder = 'A kutya neve…'
    input.focus({ preventScroll: true })
    return botSay('És hogy hívják a kutyát?')
  }
}

form.addEventListener('submit', (e) => {
  e.preventDefault()
  const text = input.value.trim().slice(0, 200)
  if (!text) return
  input.value = ''
  if (booking?.step === 'name') {
    const dog = text.slice(0, 40)
    const s = SIZES.find((x) => x.id === booking.size)
    bubble('me', dog)
    input.placeholder = 'Írja be a kérdését…'
    const done = booking
    booking = null
    return botSay(
      `Rögzítve: ${dog}, ${done.label}, ${s.label.toLowerCase()}, ${ft(s.price)}. Előző nap 17 órakor emlékeztető SMS-t küldünk. (Bemutató: valójában nem megy ki üzenet.)`,
      [{ label: 'Új kérdés', ask: 'Szia!' }],
    )
  }
  ask(text)
})

document.addEventListener('click', (e) => {
  const t = e.target.closest('[data-ask]')
  if (!t) return
  if (t.tagName === 'BUTTON') $('#kerdezzen').scrollIntoView({ behavior: calm ? 'auto' : 'smooth', block: 'start' })
  booking = null
  ask(t.dataset.ask)
})

botSay('Üdvözöljük! Árakról, szabad időpontokról, nyitvatartásról és a címről tudok válaszolni.', [
  { label: 'Árak', ask: 'Mennyibe kerül?' },
  { label: 'Szabad időpont', ask: 'Mikor van szabad időpont?' },
  { label: 'Nyitvatartás', ask: 'Mikor vannak nyitva?' },
])

/* Missed-call simulation */
const callBtn = $('[data-call]')
const salon = $('[data-salon]')
const you = $('[data-you]')
callBtn.addEventListener('click', async () => {
  callBtn.disabled = true
  salon.className = 'phone salon ring'
  you.classList.remove('got')
  $('[data-sms]').hidden = true
  $('[data-idle]').hidden = false
  $('[data-idle]').textContent = 'Kicseng…'
  await wait(3200)
  salon.className = 'phone salon missed'
  $('[data-idle]').textContent = 'Nem vették fel.'
  await wait(1400)
  $('[data-sms-text]').textContent = missedCallSms(new Date())
  $('[data-idle]').hidden = true
  $('[data-sms]').hidden = false
  you.classList.add('got')
  callBtn.disabled = false
  callBtn.textContent = 'Újra hívom'
})

/* Prices */
$('[data-sizes]').replaceChildren(
  ...SIZES.map((s, i) => {
    const li = document.createElement('li')
    li.className = 'size'
    li.style.setProperty('--d', i)
    li.innerHTML = '<span class="paw" aria-hidden="true"></span><b></b><span class="price"></span><small></small>'
    li.querySelector('b').textContent = s.label
    li.querySelector('.price').textContent = ft(s.price)
    li.querySelector('small').textContent = `kb. ${s.minutes} perc`
    return li
  }),
)
$('[data-extras]').replaceChildren(
  ...EXTRAS.map((x) => {
    const li = document.createElement('li')
    li.innerHTML = '<span></span><span class="lead" aria-hidden="true"></span><b></b>'
    li.firstChild.textContent = x.label
    li.lastChild.textContent = ft(x.price)
    return li
  }),
)

/* Opening hours, today highlighted */
const names = ['Vasárnap', 'Hétfő', 'Kedd', 'Szerda', 'Csütörtök', 'Péntek', 'Szombat']
const today = new Date().getDay()
$('[data-hours] tbody').replaceChildren(
  ...[1, 2, 3, 4, 5, 6, 0].map((d) => {
    const tr = document.createElement('tr')
    if (d === today) tr.className = 'today'
    const h = HOURS[d]
    tr.innerHTML = '<th scope="row"></th><td></td>'
    tr.firstChild.textContent = names[d]
    tr.lastChild.textContent = h ? `${h[0]}:00–${h[1]}:00` : 'zárva'
    return tr
  }),
)

/* Things surface like they come up out of the water */
const io = new IntersectionObserver(
  (entries) => entries.forEach((en) => en.isIntersecting && (en.target.classList.add('up'), io.unobserve(en.target))),
  { rootMargin: '0px 0px -8% 0px' },
)
document.querySelectorAll('.band-head, .chat, .phone, .step, .size, .hours').forEach((el) => {
  el.classList.add('surface')
  io.observe(el)
})
