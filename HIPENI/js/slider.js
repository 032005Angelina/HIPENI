let slides = document.querySelectorAll(".slide");
let nextBtn = document.querySelector(".next");
let prevBtn = document.querySelector(".prev");

if(slides.length > 0){

let index = 0;

function showSlide(i){

slides.forEach((slide)=>{
slide.classList.remove("active");
});

slides[i].classList.add("active");

}

function nextSlide(){

index++;

if(index >= slides.length){
index = 0;
}

showSlide(index);

}

function prevSlide(){

index--;

if(index < 0){
index = slides.length - 1;
}

showSlide(index);

}

/* AUTO SLIDE */

setInterval(nextSlide,10000);

/* MANUAL BUTTON */

if(nextBtn){
nextBtn.addEventListener("click",nextSlide);
}

if(prevBtn){
prevBtn.addEventListener("click",prevSlide);
}

}