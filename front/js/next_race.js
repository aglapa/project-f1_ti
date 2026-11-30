async function next_race() {
        console.log("chój");
        const last_race_api = "https://api.openf1.org/v1/sessions?session_key=latest";
        const api_ask = await fetch(last_race_api).then(response => response.json());
        console.log(api_ask);
        const meeting = api_ask?.[0];
        console.log(meeting);
        const meeting_key = meeting?.meeting_key + 1;
        const next_race = `https://api.openf1.org/v1/sessions?meeting_key=${meeting_key}`;
        const next_race_api = await fetch(next_race).then(response => response.json());
        console.log(next_race_api);
        console.log(Object.keys(next_race_api));
        const element = document.getElementById("info");
        element.innerHTML = "<h2>Następny wyścig:</h2>";
        element.innerHTML += "<h3>Państwo: " + next_race_api?.[0]?.country_name + "</h3>";
        element.innerHTML += "<h3>Tor: " + next_race_api?.[0]?.circuit_short_name + "</h3>";
        for (let i = 0; i < next_race_api.length; i++) {
            const wpis = document.createElement("p");
            wpis.textContent = replacer(next_race_api?.[i]?.session_name) + " o " + next_race_api?.[i]?.date_start;
            element.appendChild(wpis);
        }
}

function replacer(session_name){
    session_name = session_name.replace("Practice", "Trening");
    session_name = session_name.replace("Qualifying", "Kwalifikacje");
    session_name = session_name.replace("Race", "Wyścig");
    return session_name;
}