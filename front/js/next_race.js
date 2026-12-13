function formatDate(iso) {
  if (!iso) return "data nieznana";
  return new Date(iso + "T00:00:00").toLocaleDateString("pl-PL", {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric",
  });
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
    const res = await fetch("/api/next-race");
    if (!res.ok) throw new Error(res.status);
    const race = await res.json();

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
  } catch (e) {
    box.textContent = "Nie udało się pobrać następnego wyścigu.";
  }
}

document.addEventListener("DOMContentLoaded", loadNextRace);