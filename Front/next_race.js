const last_race_api = "https://api.openf1.org/v1/sessions?session_key=latest";

async function next_race() {
    const api_ask = await fetch(last_race_api).then(response => response.json());
    const meeting = api_ask?.[0];
    const meeting_key = meeting?.meeting_key + 1;

    const next_race = `https://api.openf1.org/v1/sessions?meeting_key=${meeting_key}`;
    const next_race_api = await fetch(next_race).then(response => response.json());
    console.log(next_race_api);
    console.log(Object.keys(next_race_api));
    const element = document.getElementById("info");
    for (let i = 0; i < next_race_api.length; i++) {
        const wpis = document.createElement("p");
        wpis.textContent = next_race_api?.[i]?.session_name + " on " + next_race_api?.[i]?.date_start;
        element.appendChild(wpis);
    }
}