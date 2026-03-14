
const images = document.querySelectorAll(".gallery-item");
const lightbox = document.querySelector(".lightbox");
const lightboxImg = document.querySelector(".lightbox-img");
const closeBtn = document.querySelector(".close-btn");
const nextBtn = document.querySelector(".next-btn");
const prevBtn = document.querySelector(".prev-btn");

let currentIndex = 0;

/* OPEN LIGHTBOX */

images.forEach((img,index)=>{
img.addEventListener("click",()=>{
lightbox.style.display="flex";
lightboxImg.src = img.src;
currentIndex = index;
});
});

/* CLOSE */

closeBtn.onclick=()=>{
lightbox.style.display="none";
}

/* NEXT */

nextBtn.onclick=()=>{
currentIndex++;
if(currentIndex>=images.length){
currentIndex=0;
}
lightboxImg.src=images[currentIndex].src;
}

/* PREVIOUS */

prevBtn.onclick=()=>{
currentIndex--;
if(currentIndex<0){
currentIndex=images.length-1;
}
lightboxImg.src=images[currentIndex].src;
}

/* AUTO SLIDER */

setInterval(()=>{
currentIndex++;
if(currentIndex>=images.length){
currentIndex=0;
}
},4000);