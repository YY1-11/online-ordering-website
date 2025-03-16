const scrollRevealOption = {
    distance: "50px",
    origin: "bottom",
    duration: 1000,
};

ScrollReveal().reveal("#page-header h1",{
    ...scrollRevealOption,
});

ScrollReveal().reveal("#page-header h2",{
    ...scrollRevealOption,
    delay: 500
});

const info = document.querySelector(".info-grid");

info.addEventListener("click", (e) =>{
    const target = e.target;
    const infoCard = target.closest(".info-card")
    if(target.classList.contains("fa-sort-down")){
        if(infoCard.classList.contains("active")){
            infoCard.classList.remove("active")
        }else{
            Array.from(info.children).forEach((item)=>{
                item.classList.remove("active");

            });
            infoCard.classList.add("active");
        }
    }
});


ScrollReveal().reveal(".info-image img", {
    ...scrollRevealOption,
    origin: "left",
});

ScrollReveal().reveal(".featured-card", {
    ...scrollRevealOption,
    interval: 500,
});