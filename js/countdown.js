
function getNextSunday1AM() {
    const now = new Date();
    let next = new Date();

    // Set to today 1:00 AM
    next.setHours(1, 0, 0, 0);

    // Day difference to Sunday (0 = Sunday)
    const day = now.getDay();
    const diff = (7 - day) % 7;

    // If today is Sunday and time has passed 1AM → go next week
    if (diff === 0 && now > next) {
        next.setDate(now.getDate() + 7);
    } else {
        next.setDate(now.getDate() + diff);
    }

    return next;
}

function updateCountdown() {
    const now = new Date().getTime();
    const target = getNextSunday1AM().getTime();

    const gap = target - now;

    const days = Math.floor(gap / (1000 * 60 * 60 * 24));
    const hours = Math.floor((gap / (1000 * 60 * 60)) % 24);
    const minutes = Math.floor((gap / (1000 * 60)) % 60);
    const seconds = Math.floor((gap / 1000) % 60);

    document.getElementById("cd-days").innerText = days;
    document.getElementById("cd-hours").innerText = hours;
    document.getElementById("cd-minutes").innerText = minutes;
    document.getElementById("cd-seconds").innerText = seconds;
}

// Update every second
setInterval(updateCountdown, 1000);
updateCountdown();

