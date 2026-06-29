function updateClock() {

    const now = new Date();

    const options = {

        weekday: 'long',

        year: 'numeric',

        month: 'long',

        day: 'numeric'

    };

    const tanggal = now.toLocaleDateString('id-ID', options);

    const jam = now.toLocaleTimeString('id-ID');

    document.getElementById("clock").innerHTML =
        tanggal + " • " + jam;

}

updateClock();

setInterval(updateClock,1000);
