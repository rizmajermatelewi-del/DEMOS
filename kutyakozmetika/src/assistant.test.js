import { test } from 'node:test'
import assert from 'node:assert/strict'
import { answer, sizeFrom, freeSlots, soonest, dayFrom, isOpen, missedCallSms, HOURS } from './assistant.js'

const thu10 = new Date(2026, 11, 3, 10, 0) // Thursday, open
const sun20 = new Date(2026, 11, 6, 20, 0) // Sunday evening, closed

test('size from weight and words', () => {
  assert.equal(sizeFrom('15 kilós keverék'), 'kozepes')
  assert.equal(sizeFrom('8 kg'), 'kicsi')
  assert.equal(sizeFrom('42kg-os'), 'orias')
  assert.equal(sizeFrom('nagy testű labrador'), 'nagy')
  assert.equal(sizeFrom('nagyon aranyos'), null)
  assert.equal(sizeFrom('kis tacskó'), 'kicsi')
})

test('price question with a size names the exact price', () => {
  const a = answer('Mennyibe kerül egy 15 kilós kutya?', thu10)
  assert.match(a.text, /8 900 Ft/)
})

test('price question without a size asks for the size', () => {
  const a = answer('mennyi az ár?', thu10)
  assert.equal(a.chips.length, 4)
  assert.ok(!/\d \d{3} Ft/.test(a.text))
})

test('unknown question hands off instead of guessing', () => {
  const a = answer('Csináltok tépőzáras pórázt?', thu10)
  assert.equal(a.handoff, true)
})

test('free slots respect hours, one-hour lead and closed days', () => {
  for (const t of freeSlots(thu10, thu10)) assert.ok(t >= '11:00')
  assert.deepEqual(freeSlots(new Date(2026, 11, 7), thu10), []) // Monday
  for (const t of freeSlots(new Date(2026, 11, 5), thu10)) assert.ok(Number(t.slice(0, 2)) < HOURS[6][1]) // Saturday
})

test('sample bookings are stable per day', () => {
  const d = new Date(2026, 11, 9)
  assert.deepEqual(freeSlots(d, thu10), freeSlots(d, thu10))
})

test('soonest returns bookable slots in order', () => {
  const s = soonest(sun20, 3)
  assert.equal(s.length, 3)
  assert.ok(s.every((x) => HOURS[x.day.getDay()]))
})

test('a named closed day offers the next slots', () => {
  const a = answer('hétfőn tudtok fogadni?', thu10)
  assert.match(a.text, /zárva/)
  assert.ok(a.chips.length > 0 && a.chips.every((c) => c.book))
})

test('day words', () => {
  assert.equal(dayFrom('holnap délelőtt', thu10).getDate(), 4)
  assert.equal(dayFrom('holnapután', thu10).getDate(), 5)
  assert.equal(dayFrom('kedden', thu10).getDate(), 8)
  assert.equal(dayFrom('csütörtök', thu10).getDate(), 3)
})

test('hours answer reflects open/closed now', () => {
  assert.ok(isOpen(thu10))
  assert.match(answer('Meddig vagytok nyitva?', thu10).text, /Most nyitva/)
  assert.match(answer('nyitva vagytok?', sun20).text, /kedd \(12\. 8\.\) 8 órakor/)
})

test('missed-call SMS depends on opening hours', () => {
  assert.match(missedCallSms(thu10), /épp fürdetünk/)
  assert.match(missedCallSms(sun20), /zárva/)
})

test('cats are refused, vaccination answered', () => {
  assert.match(answer('Macskát is?', thu10).text, /csak kutyákat/)
  assert.match(answer('kell oltás?', thu10).text, /veszettség/)
})
