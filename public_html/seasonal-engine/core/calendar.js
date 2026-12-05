// CCS Seasonal Engine R1. All dates are inclusive, Gregorian, in Asia/Colombo.
export const ZONE = 'Asia/Colombo';
export function dateKey(now = new Date()) {
  const parts = new Intl.DateTimeFormat('en-CA', {timeZone:ZONE,year:'numeric',month:'2-digit',day:'2-digit',calendar:'gregory',numberingSystem:'latn'}).formatToParts(now);
  const p = Object.fromEntries(parts.map(x=>[x.type,x.value]));
  return `${p.year}-${p.month}-${p.day}`;
}
export function validDate(s) {
  if(typeof s!=='string'||!/^\d{4}-\d{2}-\d{2}$/.test(s))return false;
  const d=new Date(s+'T00:00:00Z');return !Number.isNaN(+d)&&d.toISOString().slice(0,10)===s;
}
function validMonthDay(s){return typeof s==='string'&&validDate('2000-'+s);}
export function inRange(today,range){
  if(!validDate(today)||!range||range.approved!==true)return false;
  if(range.annual===true){
    if(!validMonthDay(range.start)||!validMonthDay(range.end))return false;
    const d=today.slice(5);return range.start<=range.end ? range.start<=d&&d<=range.end : d>=range.start||d<=range.end;
  }
  return validDate(range.start)&&validDate(range.end)&&range.start<=range.end&&range.start<=today&&today<=range.end;
}
export function pickEvent(calendar,settings,today,knownPresets){
  if(settings?.enabled!==true||settings?.emergencyOff===true||!validDate(today)||!Array.isArray(calendar?.events))return null;
  knownPresets = new Set([...knownPresets].filter(id=>id!=='easter'&&id!=='environment-day'));
  // Explicit owner override may use any built-in preset, independent of automatic dates.
  // Optional festivals remain disabled for automatic selection. Legacy date-range overrides still work.
  const m=settings.manual;
  if(settings.mode==='manual'&&m?.override===true){
    return m.approved===true&&typeof m.id==='string'&&knownPresets.has(m.id)?{id:m.id,preset:m.id}:null;
  }
  const events=calendar.events.filter(e=>e&&typeof e.id==='string'&&/^[a-z0-9-]{1,48}$/.test(e.id)&&knownPresets.has(e.preset)&&e.enabled===true&&settings.festivals?.[e.id]!==false&&Array.isArray(e.ranges));
  if(settings.mode==='manual'){
    const m=settings.manual;
    if(!m||!inRange(today,m))return null;
    return events.find(e=>e.id===m.id)||null;
  }
  if(settings.mode!=='automatic')return null;
  return events.filter(e=>e.ranges.some(r=>inRange(today,r))).sort((a,b)=>(Number.isFinite(b.priority)?b.priority:0)-(Number.isFinite(a.priority)?a.priority:0)||a.id.localeCompare(b.id))[0]||null;
}

// Year of the upcoming celebration in December, current year in January.
export function greetingYear(today){return Number(today.slice(0,4))+(today.slice(5,7)==='12'?1:0);}
