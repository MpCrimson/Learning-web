

var countDownDate = new Date("april 19, 2026 16:15:00").getTime();


var x = setInterval(function () {

    var counter = document.querySelector("#countdown")
    var now = new Date().getTime();
    var distance = countDownDate - now;
    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);
    counter.innerHTML = days + "d " + hours + "h "
        + minutes + "m " + seconds + "s ";
    if (distance < 0) {
        clearInterval(x);
        counter.innerHTML = "It's jover";
        document.querySelector("#winner-container").classList.remove("d-none");
    }
}, 1000);


