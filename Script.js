function ScriptForm() {
    /*This is where this finds the input box and see what the user typed in and then stores it.*/
    let name = document.getElementById("fullname").value;
    let age = document.getElementById("age").value;
    let exp = document.getElementById("experience").value;
    let reason = document.getElementById("reason").value;
    let flown = document.getElementById("flown").value;

/*So this is like an if else statment if they don't fill this form out then its going to give them an alert box on each of them.*/ 
if (name === "") {
    alert("Please enter your full name.");
    return false;
}

if (age === "" || age < 18) {
    alert("Please enter your age (18+ required).");
    return false;
}

if (exp === "") {
    alert("Please enter years of flight experience.");
    return false;
}

if (reason === "") {
    alert("Please explain why you want to fly to Mars.");
    return false;
}

if (flown === "") {
    alert("Please select Yes or No if you have flown before");
    return false;
}
/*After checking each box to make sure its fill out then the form can go through.*/
return true;
}