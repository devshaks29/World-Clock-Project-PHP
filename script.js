function updateClocks() {
    clocks.forEach((clock, index) => {
        clock.second++;

        if (clock.second === 60) {
            clock.second = 0;
            clock.minute++;
        }
        if (clock.minute === 60) {
            clock.minute = 0;
            clock.hour++;
        }

        if (clock.hour === 12 && clock.minute === 0 && clock.second === 0) {
            clock.ampm = clock.ampm === "AM" ? "PM" : "AM";
        }
        if (clock.hour > 12) clock.hour = 1;
        if (clock.hour === 0) clock.hour = 12;

        const el = document.querySelector(`[data-index="${index}"]`);
        el.querySelector(".hour").innerText = String(clock.hour).padStart(2, "0");
        el.querySelector(".minute").innerText = String(clock.minute).padStart(2, "0");
        el.querySelector(".second").innerText = String(clock.second).padStart(2, "0");
        el.querySelector(".ampm").innerText = clock.ampm;
    });
}
setInterval(updateClocks, 1000);
