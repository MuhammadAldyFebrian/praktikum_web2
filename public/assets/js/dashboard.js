function updateClock() {

    const now = new Date();

    const greeting = document.getElementById("greeting");
    const clock = document.getElementById("clock");

    let salam = "";

    const jam = now.getHours();

    if (jam >= 4 && jam < 11) {

        salam = "🌞 Selamat Pagi";

    } else if (jam >= 11 && jam < 15) {

        salam = "☀️ Selamat Siang";

    } else if (jam >= 15 && jam < 18) {

        salam = "🌤️ Selamat Sore";

    } else {

        salam = "🌙 Selamat Malam";

    }

    greeting.innerHTML = salam;

    const tanggal = now.toLocaleDateString("id-ID", {

        weekday: "long",

        day: "numeric",

        month: "long",

        year: "numeric"

    });

    const waktu = now.toLocaleTimeString("id-ID", {

        hour: "2-digit",

        minute: "2-digit",

        second: "2-digit"

    });

    clock.innerHTML = `${tanggal} • ${waktu}`;

}

updateClock();

setInterval(updateClock, 1000);
