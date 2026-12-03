/* The salon's assistant. It answers only from the facts below and never
   guesses: anything it can't match goes to the groomer ("továbbítom").
   Scripted on purpose (no AI service behind it), so the demo costs nothing
   and can't be talked into inventing a price. */

export const SALON = {
  name: 'Habfürdő Kutyakozmetika',
  address: 'Kossuth Lajos utca 41., 2336 Dunavarsány',
  phone: '+36 24 555 0718',
  parking: 'Az udvarban két autónak van hely.',
}

export const SIZES = [
  { id: 'kicsi', label: 'Kis testű (10 kg-ig)', price: 6500, minutes: 60 },
  { id: 'kozepes', label: 'Közepes (10–25 kg)', price: 8900, minutes: 90 },
  { id: 'nagy', label: 'Nagy testű (25–40 kg)', price: 11900, minutes: 90 },
  { id: 'orias', label: 'Óriás (40 kg felett)', price: 14900, minutes: 120 },
]

export const EXTRAS = [
  { id: 'karom', label: 'Karomvágás külön', price: 1500 },
  { id: 'ful', label: 'Fültisztítás', price: 1200 },
  { id: 'csomo', label: 'Csomóbontás (15 percenként)', price: 2000 },
]

// 0 = Sunday. Tuesday to Friday 8–17, Saturday 8–14.
export const HOURS = { 2: [8, 17], 3: [8, 17], 4: [8, 17], 5: [8, 17], 6: [8, 14] }
export const SLOT_TIMES = ['08:00', '09:30', '11:00', '13:00', '14:30', '16:00']

const DAY_NAMES = ['vasárnap', 'hétfő', 'kedd', 'szerda', 'csütörtök', 'péntek', 'szombat']
const DAY_KEYS = ['vasarnap', 'hetfo', 'kedd', 'szerda', 'csutortok', 'pentek', 'szombat']

export const ft = (n) => `${String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ' ')} Ft`

export const fold = (s) => s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')

const tokens = (s) => fold(s).split(/[^a-z0-9]+/).filter(Boolean)

const has = (toks, ...prefixes) => toks.some((t) => prefixes.some((p) => t.startsWith(p)))

const cap = (s) => s.charAt(0).toUpperCase() + s.slice(1)

const dayStart = (d) => new Date(d.getFullYear(), d.getMonth(), d.getDate())

const addDays = (d, n) => new Date(d.getFullYear(), d.getMonth(), d.getDate() + n)

export const dateKey = (d) => `${d.getFullYear()}-${d.getMonth() + 1}-${d.getDate()}`

export const dayLabel = (d, now) => {
  const diff = Math.round((dayStart(d) - dayStart(now)) / 864e5)
  if (diff === 0) return 'ma'
  if (diff === 1) return 'holnap'
  return `${DAY_NAMES[d.getDay()]} (${d.getMonth() + 1}. ${d.getDate()}.)`
}

export function sizeFrom(text) {
  const toks = tokens(text)
  const kg = fold(text).match(/(\d+(?:[.,]\d+)?)\s*(kg|kilo)/)
  if (kg) {
    const w = parseFloat(kg[1].replace(',', '.'))
    return w <= 10 ? 'kicsi' : w <= 25 ? 'kozepes' : w <= 40 ? 'nagy' : 'orias'
  }
  if (has(toks, 'oria')) return 'orias'
  if (toks.some((t) => t.startsWith('nagy') && !t.startsWith('nagyon'))) return 'nagy'
  if (has(toks, 'kozep')) return 'kozepes'
  if (has(toks, 'kicsi', 'kis', 'mini', 'toy')) return 'kicsi'
  return null
}

// Sample bookings: the same day always shows the same taken slots.
const taken = (d, time) => {
  let h = 7
  for (const c of dateKey(d) + time) h = (h * 31 + c.charCodeAt(0)) >>> 0
  return h % 3 === 0
}

export function freeSlots(day, now) {
  const hours = HOURS[day.getDay()]
  if (!hours) return []
  return SLOT_TIMES.filter((t) => {
    const [hh, mm] = t.split(':').map(Number)
    if (hh >= hours[1]) return false
    const at = new Date(day.getFullYear(), day.getMonth(), day.getDate(), hh, mm)
    return at - now >= 60 * 60 * 1000 && !taken(day, t)
  })
}

export function isOpen(now) {
  const h = HOURS[now.getDay()]
  const t = now.getHours() + now.getMinutes() / 60
  return Boolean(h) && t >= h[0] && t < h[1]
}

export function nextOpening(now) {
  for (let i = 0; i < 8; i++) {
    const d = addDays(now, i)
    const h = HOURS[d.getDay()]
    if (!h) continue
    const at = new Date(d.getFullYear(), d.getMonth(), d.getDate(), h[0])
    if (at > now) return { day: d, hour: h[0] }
  }
  return null
}

// The day the visitor named ("ma", "holnap", "holnapután", a weekday), else null.
export function dayFrom(text, now) {
  const toks = tokens(text)
  if (has(toks, 'holnaputan')) return addDays(now, 2)
  if (toks.includes('holnap')) return addDays(now, 1)
  if (toks.includes('ma') || has(toks, 'mara')) return dayStart(now)
  const idx = DAY_KEYS.findIndex((k) => has(toks, k))
  if (idx < 0) return null
  return addDays(now, (idx - now.getDay() + 7) % 7)
}

// The soonest free slots from `from` on, at most `count`.
export function soonest(now, count = 3, from = now) {
  const out = []
  for (let i = 0; i < 21 && out.length < count; i++) {
    const d = addDays(from, i)
    for (const t of freeSlots(d, now)) if (out.length < count) out.push({ day: d, time: t })
  }
  return out
}

const slotChips = (slots, now) =>
  slots.map((s) => ({ label: `${dayLabel(s.day, now)} ${s.time}`, book: { date: dateKey(s.day), time: s.time } }))

export const hoursText = () =>
  [2, 3, 4, 5, 6].map((d) => `${DAY_NAMES[d]} ${HOURS[d][0]}–${HOURS[d][1]}`).join(', ') + '. Vasárnap és hétfőn zárva.'

const MENU = [
  { label: 'Árak', ask: 'Mennyibe kerül?' },
  { label: 'Szabad időpont', ask: 'Mikor van szabad időpont?' },
  { label: 'Nyitvatartás', ask: 'Mikor vannak nyitva?' },
]

/* answer(text, now) → { text, chips?, handoff? }
   A chip is { label, ask } (asks again) or { label, book: { date, time } } (starts a booking).
   handoff: true when the question goes to the groomer instead of a guess. */
export function answer(text, now = new Date()) {
  const toks = tokens(text)
  if (!toks.length) return { text: 'Írja be nyugodtan a kérdését, például: „Mennyibe kerül egy 15 kilós kutya?”' }

  if (has(toks, 'macsk', 'cica', 'nyul')) {
    return { text: 'Sajnos csak kutyákat fogadunk.' }
  }

  if (has(toks, 'olt', 'veszett', 'bolh')) {
    return { text: 'Érvényes veszettség elleni oltás kell, az oltási könyvet kérjük elhozni. Bolhás kutyát nem tudunk fogadni, előtte kérjük kezelni.' }
  }

  if (has(toks, 'karom')) {
    return { text: `A karomvágás minden csomagban benne van. Fürdetés nélkül külön ${ft(1500)}, nyitvatartási időben előjegyzés nélkül is.` }
  }

  const day = dayFrom(text, now)
  const aboutHours = has(toks, 'nyitva', 'nyit', 'zar', 'meddig')
  const wantsSlot = has(toks, 'szabad', 'idopont', 'foglal', 'hely', 'bejel', 'mehet', 'vihet', 'hozhat')
  if (wantsSlot || (day && !aboutHours)) {
    if (!day) return { text: 'A legközelebbi szabad időpontok. Melyik legyen?', chips: slotChips(soonest(now), now) }
    const free = freeSlots(day, now)
    if (free.length) {
      return { text: `${cap(dayLabel(day, now))} ezek szabadok. Melyik legyen?`, chips: slotChips(free.map((t) => ({ day, time: t })), now) }
    }
    const why = HOURS[day.getDay()] ? 'már minden időpont foglalt' : 'zárva vagyunk'
    return { text: `${cap(dayLabel(day, now))} ${why}. Ezek a legközelebbiek:`, chips: slotChips(soonest(now, 3, day), now) }
  }

  if (aboutHours || has(toks, 'mikor', 'hany', 'ora')) {
    let status
    if (isOpen(now)) status = `Most nyitva vagyunk, ma ${HOURS[now.getDay()][1]} óráig.`
    else {
      const n = nextOpening(now)
      status = `Most zárva vagyunk, ${dayLabel(n.day, now)} ${n.hour} órakor nyitunk.`
    }
    return { text: `${status} Nyitvatartás: ${hoursText()}` }
  }

  if (has(toks, 'hol', 'cim', 'parkol', 'merre', 'utca', 'talal')) {
    return { text: `${SALON.address}. ${SALON.parking}` }
  }

  if (has(toks, 'ar', 'mennyi', 'kerul', 'kolt', 'fizet', 'dij')) {
    const size = sizeFrom(text)
    if (size) {
      const s = SIZES.find((x) => x.id === size)
      return {
        text: `${s.label}: fürdetés, szárítás, nyírás és karomvágás együtt ${ft(s.price)}, körülbelül ${s.minutes} perc. Csomós szőrnél a csomóbontás külön ${ft(2000)} / 15 perc.`,
        chips: [{ label: 'Szabad időpontok', ask: 'Mikor van szabad időpont?' }],
      }
    }
    return {
      text: 'Az ár a kutya méretétől függ, és benne van a fürdetés, szárítás, nyírás és karomvágás. Mekkora a kutyája?',
      chips: SIZES.map((s) => ({ label: s.label, ask: `Mennyibe kerül, ha ${s.label.toLowerCase()}?` })),
    }
  }

  if (has(toks, 'szia', 'hello', 'udv', 'jo', 'koszon')) {
    return { text: 'Üdvözöljük! Árakról, szabad időpontokról, nyitvatartásról és a címről tudok válaszolni.', chips: MENU }
  }

  return {
    text: 'Erre nem szeretnék rosszat mondani, ezért továbbítom a kozmetikusnak, és még ma visszaírunk. Addig ezekben segíthetek:',
    handoff: true,
    chips: MENU.slice(0, 2),
  }
}

// The text a caller gets when nobody can pick up.
export function missedCallSms(now) {
  if (isOpen(now)) {
    return `${SALON.name}: Elnézést, épp fürdetünk, ezért nem tudtuk felvenni. Hamarosan visszahívjuk, vagy foglaljon itt azonnal: habfurdo.hu/foglalas`
  }
  const n = nextOpening(now)
  return `${SALON.name}: Most zárva vagyunk, ${dayLabel(n.day, now)} ${n.hour} órakor nyitunk. Időpontot most is foglalhat: habfurdo.hu/foglalas`
}
