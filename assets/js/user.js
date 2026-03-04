const fade = document.querySelectorAll(".fade");

function showFade(){
    const trigger = window.innerHeight * 0.85;
    fade.forEach(el=>{
        if(el.getBoundingClientRect().top < trigger){
            el.classList.add("show");
        }
    });
}

window.addEventListener("scroll",showFade);
showFade();