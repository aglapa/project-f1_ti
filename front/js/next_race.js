const COOKIE_NAME = "next_race";

function getCookie(name) {
  const c = document.cookie.split("; ").find(x => x.startsWith(name + "="));
  return c ? decodeURIComponent(c.slice(name.length + 1)) : null;
}

function setCookie(name, value, expires) {
  document.cookie =
    `${name}=${encodeURIComponent(value)}; expires=${expires.toUTCString()}; path=/; SameSite=Lax`;
}

// do końca dnia ostatniej sesji, ale max 24h
function cacheExpiry(race) {
  let exp = new Date(Date.now() + 24 * 60 * 60 * 1000);
  const dates = race.sessions.map(s => s.date).filter(Boolean).sort();
  if (dates.length) {
    const end = new Date(dates[dates.length - 1] + "T23:59:59");
    if (end < exp) exp = end;
  }
  return exp;
}

async function getNextRace() {
  const cached = getCookie(COOKIE_NAME);
  if (cached) {
    try {
      return JSON.parse(cached);
    } catch (e) {
      /* uszkodzone ciasteczko, pobierz od nowa */
    }
  }

  const res = await fetch("/api/next-race");
  if (!res.ok) throw new Error(res.status);
  const race = await res.json();

  setCookie(COOKIE_NAME, JSON.stringify(race), cacheExpiry(race));
  return race;
}

function formatDate(iso) {
  if (!iso) return "data nieznana";
  return new Date(iso + "T00:00:00").toLocaleDateString("pl-PL", {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric",
  });
}

function render(race, box) {
  box.innerHTML = "";

  const title = document.createElement("h3");
  title.textContent = race.name;

  const sub = document.createElement("p");
  sub.textContent = `Runda ${race.round}, sezon ${race.year}`;

  const list = document.createElement("ul");
  for (const s of race.sessions) {
    const li = document.createElement("li");
    li.textContent = `${s.ses_name}: ${formatDate(s.date)}` + (s.time ? `, ${s.time}` : "");
    list.appendChild(li);
  }

  box.append(title, sub, list);
}

async function loadNextRace() {
  const info = document.getElementById("info");
  if (!info) return;

  let box = document.getElementById("next-race");
  if (!box) {
    info.innerHTML = "<h2>Następny wyścig</h2><div id='next-race'></div>";
    box = document.getElementById("next-race");
  }

  try {
    render(await getNextRace(), box);
  } catch (e) {
    box.textContent = "Nie udało się pobrać następnego wyścigu.";
  }
}

document.addEventListener("DOMContentLoaded", loadNextRace);