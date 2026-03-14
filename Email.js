
(function(){
emailjs.init("YOUR_PUBLIC_KEY");
})();

document.getElementById("bookingForm").addEventListener("submit", function(event){

event.preventDefault();

emailjs.sendForm(
'YOUR_SERVICE_ID',
'YOUR_TEMPLATE_ID',
this
)

.then(function(){

document.getElementById("successMsg").innerText =
"Booking request sent successfully!";

document.getElementById("bookingForm").reset();

},

function(error){

alert("Failed to send booking. Try again.");

});

});

