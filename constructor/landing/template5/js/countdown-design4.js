"use strict";
document.addEventListener("DOMContentLoaded", function () {
  function initializeCountdown() {
    const now = new Date();
    const tomorrow = new Date();
    tomorrow.setDate(now.getDate() + 1);
    tomorrow.setHours(0, 0, 0, 0);

    const countdownTimers = document.querySelectorAll(".countdown");

    countdownTimers.forEach((timer) => {
      const hoursEl = timer.querySelector(".count.hours");
      const minutesEl = timer.querySelector(".count.minutes");
      const secondsEl = timer.querySelector(".count.seconds");

      // Пропускаем таймеры с отсутствующими элементами
      if (!hoursEl || !minutesEl || !secondsEl) return;

      const updateTimer = () => {
        const currentTime = new Date().getTime();
        const timeRemaining = tomorrow - currentTime;

        if (timeRemaining > 0) {
          const hours = Math.floor(
            (timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
          );
          const minutes = Math.floor(
            (timeRemaining % (1000 * 60 * 60)) / (1000 * 60)
          );
          const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

          hoursEl.innerHTML = `
            <span>${Math.floor(hours / 10)}</span><span>${hours % 10}</span>`;
          minutesEl.innerHTML = `
            <span>${Math.floor(minutes / 10)}</span><span>${
            minutes % 10
          }</span>`;
          secondsEl.innerHTML = `
            <span>${Math.floor(seconds / 10)}</span><span>${
            seconds % 10
          }</span>`;
        } else {
          clearInterval(interval);
        }
      };

      updateTimer();
      const interval = setInterval(updateTimer, 1000);
    });
  }

  initializeCountdown();
});


