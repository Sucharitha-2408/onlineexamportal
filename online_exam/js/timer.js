function startTimer(minutes) {
  let duration = minutes * 60;
  let timer = document.getElementById("timer");
  let interval = setInterval(() => {
    let m = Math.floor(duration / 60);
    let s = duration % 60;
    timer.innerHTML = `Time Left: ${m}:${s < 10 ? '0' : ''}${s}`;
    if (--duration < 0) {
      clearInterval(interval);
      document.forms[0].submit();
    }
  }, 1000);
}
