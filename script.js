document.getElementById("ticketForm").addEventListener("submit", function(e){

e.preventDefault();

let v = this.vehicle_number.value;
let type = this.vehicle_type.value;
let entry = new Date(this.entry_time.value);
let exit = new Date(this.exit_time.value);

let hours = Math.ceil((exit - entry)/(1000*60*60));

let fine = (type === "Car") ? hours*20 : hours*10;

document.getElementById("result").innerHTML = `
<h4>Fine: ₹${fine}</h4>
<a href="payment.php?vehicle_number=${v}&fine=${fine}" class="btn btn-success">
Pay Now
</a>
`;

});